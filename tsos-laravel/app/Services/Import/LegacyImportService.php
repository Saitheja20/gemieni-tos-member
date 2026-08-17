<?php

namespace App\Services\Import;

use App\Models\User;
use App\Models\Membership;
use App\Models\DoctorProfile;
use App\Models\DoctorFamily;
use App\Models\DoctorProfession;
use App\Models\DoctorPublication;
use App\Models\DoctorAward;
use App\Models\AbstractSubmission;
use App\Models\PaymentRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class LegacyImportService
{
    protected array $stats = [
        'users'        => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'memberships'  => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'profiles'     => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'families'     => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'professions'  => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'publications' => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'awards'       => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'abstracts'    => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
        'payments'     => ['found' => 0, 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'failed' => 0],
    ];

    protected array $failures = [];
    protected array $discardedProfiles = [];

    public function execute(bool $dryRun = true): array
    {
        $this->importUsers($dryRun);
        $this->importMemberships($dryRun);
        $this->importDoctorProfiles($dryRun);
        $this->importDoctorFamilies($dryRun);
        $this->importDoctorProfessions($dryRun);
        $this->importDoctorPublications($dryRun);
        $this->importDoctorAwards($dryRun);
        $this->importAbstractSubmissions($dryRun);
        $this->importPaymentRecords($dryRun);

        return [
            'stats'             => $this->stats,
            'failures'          => $this->failures,
            'discardedProfiles' => $this->discardedProfiles,
        ];
    }

    protected function importUsers(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('tbl_users')) {
                $rows = DB::connection('legacy')->table('tbl_users')->get();
                $this->stats['users']['found'] = count($rows);

                foreach ($rows as $row) {
                    if (empty($row->lm_no)) {
                        $this->stats['users']['skipped']++;
                        $this->failures[] = ['table' => 'tbl_users', 'id' => $row->userId ?? null, 'reason' => 'Missing lm_no identity'];
                        continue;
                    }

                    $exists = User::where('lm_no', $row->lm_no)->exists();
                    if ($exists) {
                        $this->stats['users']['updated']++;
                    } else {
                        $this->stats['users']['imported']++;
                    }

                    if (!$dryRun) {
                        User::updateOrCreate(
                            ['lm_no' => $row->lm_no],
                            [
                                'name'      => $row->name ?? 'Legacy User',
                                'email'     => $row->email ?? null,
                                'password'  => $row->password,
                                'photo'     => $row->photo ?? '',
                                'mobile'    => $row->mobile ?? '',
                                'roleId'    => $row->roleId ?? 2,
                                'isDeleted' => $row->isDeleted ?? 0,
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['users']['failed']++;
            $this->failures[] = ['table' => 'tbl_users', 'error' => $e->getMessage()];
            Log::error("Legacy Import Error (tbl_users): " . $e->getMessage());
        }
    }

    protected function importMemberships(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('membership')) {
                $rows = DB::connection('legacy')->table('membership')->get();
                $this->stats['memberships']['found'] = count($rows);

                foreach ($rows as $row) {
                    if (empty($row->memberid)) {
                        $this->stats['memberships']['skipped']++;
                        continue;
                    }

                    $exists = Membership::where('memberid', $row->memberid)->exists();
                    if ($exists) {
                        $this->stats['memberships']['updated']++;
                    } else {
                        $this->stats['memberships']['imported']++;
                    }

                    if (!$dryRun) {
                        Membership::updateOrCreate(
                            ['memberid' => $row->memberid],
                            [
                                'randomid'          => $row->randomid ?? '',
                                'fname'             => $row->fname ?? '',
                                'father_husband'    => $row->father_husband ?? '',
                                'email'             => $row->email ?? '',
                                'Mobile'            => $row->Mobile ?? '',
                                'membership'        => $row->membership ?? '',
                                'payment_status'    => $row->payment_status ?? 'NO',
                                'approve'           => $row->approve ?? 0,
                                'Present_Address'   => $row->Present_Address ?? '',
                                'Permanent_Address' => $row->Permanent_Address ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['memberships']['failed']++;
            $this->failures[] = ['table' => 'membership', 'error' => $e->getMessage()];
        }
    }

    protected function importDoctorProfiles(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('DoctorProfile')) {
                $rows = DB::connection('legacy')->table('DoctorProfile')->get();
                $this->stats['profiles']['found'] = count($rows);

                foreach ($rows as $row) {
                    if (empty($row->Memberid)) {
                        $this->stats['profiles']['skipped']++;
                        $this->discardedProfiles[] = [
                            'table'  => 'DoctorProfile',
                            'id'     => $row->Id ?? null,
                            'reason' => 'MemberID is NULL. Audited and discarded from main profile relation.'
                        ];
                        continue;
                    }

                    $exists = DoctorProfile::where('Memberid', $row->Memberid)->exists();
                    if ($exists) {
                        $this->stats['profiles']['updated']++;
                    } else {
                        $this->stats['profiles']['imported']++;
                    }

                    if (!$dryRun) {
                        DoctorProfile::updateOrCreate(
                            ['Memberid' => $row->Memberid],
                            [
                                'randomid'        => $row->randomid ?? '',
                                'FullName'        => $row->FullName ?? '',
                                'Email'           => $row->Email ?? '',
                                'Mobile'          => $row->Mobile ?? '',
                                'Gender'          => $row->Gender ?? '',
                                'DateofBirth'     => $row->DateofBirth ?? '',
                                'PresentAddress'  => $row->PresentAddress ?? '',
                                'PermanentAddress'=> $row->PermanentAddress ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['profiles']['failed']++;
            $this->failures[] = ['table' => 'DoctorProfile', 'error' => $e->getMessage()];
        }
    }

    protected function importDoctorFamilies(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('DoctorFamily')) {
                $rows = DB::connection('legacy')->table('DoctorFamily')->get();
                $this->stats['families']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['families']['imported']++;
                    if (!$dryRun) {
                        DoctorFamily::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'RegistrationID' => $row->RegistrationID ?? null,
                                'Memberid'       => $row->Memberid ?? '',
                                'Relation'       => $row->Relation ?? '',
                                'Name'           => $row->Name ?? '',
                                'Qualification'  => $row->Qualification ?? '',
                                'Designation'    => $row->Designation ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['families']['failed']++;
            $this->failures[] = ['table' => 'DoctorFamily', 'error' => $e->getMessage()];
        }
    }

    protected function importDoctorProfessions(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('DoctorPressionalDetails')) {
                $rows = DB::connection('legacy')->table('DoctorPressionalDetails')->get();
                $this->stats['professions']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['professions']['imported']++;
                    if (!$dryRun) {
                        DoctorProfession::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'regid'    => $row->regid ?? null,
                                'memberid' => $row->memberid ?? '',
                                'sector'   => $row->sector ?? '',
                                'role'     => $row->role ?? '',
                                'hospital' => $row->hospital ?? '',
                                'fromyear' => $row->fromyear ?? '',
                                'toyear'   => $row->toyear ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['professions']['failed']++;
            $this->failures[] = ['table' => 'DoctorPressionalDetails', 'error' => $e->getMessage()];
        }
    }

    protected function importDoctorPublications(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('DoctorPublications')) {
                $rows = DB::connection('legacy')->table('DoctorPublications')->get();
                $this->stats['publications']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['publications']['imported']++;
                    if (!$dryRun) {
                        DoctorPublication::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'regid'       => $row->regid ?? null,
                                'memberid'    => $row->memberid ?? '',
                                'publication' => $row->publication ?? '',
                                'year'        => $row->year ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['publications']['failed']++;
            $this->failures[] = ['table' => 'DoctorPublications', 'error' => $e->getMessage()];
        }
    }

    protected function importDoctorAwards(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('DoctorAwards')) {
                $rows = DB::connection('legacy')->table('DoctorAwards')->get();
                $this->stats['awards']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['awards']['imported']++;
                    if (!$dryRun) {
                        DoctorAward::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'regid'    => $row->regid ?? null,
                                'memberid' => $row->memberid ?? '',
                                'award'    => $row->award ?? '',
                                'year'     => $row->year ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['awards']['failed']++;
            $this->failures[] = ['table' => 'DoctorAwards', 'error' => $e->getMessage()];
        }
    }

    protected function importAbstractSubmissions(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('abstract_submission')) {
                $rows = DB::connection('legacy')->table('abstract_submission')->get();
                $this->stats['abstracts']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['abstracts']['imported']++;
                    if (!$dryRun) {
                        AbstractSubmission::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'random_id'     => $row->random_id ?? '',
                                'printno'       => $row->printno ?? '',
                                'abstracttitle' => $row->abstracttitle ?? '',
                                'Chief_Author'  => $row->Chief_Author ?? '',
                                'email'         => $row->email ?? '',
                                'phone'         => $row->phone ?? '',
                                'description'   => $row->description ?? '',
                                'status'        => $row->status ?? 0,
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['abstracts']['failed']++;
            $this->failures[] = ['table' => 'abstract_submission', 'error' => $e->getMessage()];
        }
    }

    protected function importPaymentRecords(bool $dryRun): void
    {
        try {
            if (Schema::connection('legacy')->hasTable('MemberPaymentDetails')) {
                $rows = DB::connection('legacy')->table('MemberPaymentDetails')->get();
                $this->stats['payments']['found'] = count($rows);
                foreach ($rows as $row) {
                    $this->stats['payments']['imported']++;
                    if (!$dryRun) {
                        PaymentRecord::updateOrCreate(
                            ['id' => $row->id],
                            [
                                'randomid'      => $row->randomid ?? '',
                                'mmp_txn'       => $row->mmp_txn ?? '',
                                'mer_txn'       => $row->mer_txn ?? '',
                                'amt'           => $row->amt ?? '',
                                'surcharge'     => $row->surcharge ?? '',
                                'date'          => $row->date ?? '',
                                'bank_txn'      => $row->bank_txn ?? '',
                                'discriminator' => $row->discriminator ?? '',
                                'CardNumber'    => $row->CardNumber ?? '',
                                'trans_date'    => $row->trans_date ?? '',
                                'full_name'     => $row->full_name ?? '',
                                'Email'         => $row->Email ?? '',
                                'Mobile'        => $row->Mobile ?? '',
                                'description'   => $row->description ?? '',
                                'status'        => $row->status ?? '',
                            ]
                        );
                    }
                }
            }
        } catch (\Exception $e) {
            $this->stats['payments']['failed']++;
            $this->failures[] = ['table' => 'MemberPaymentDetails', 'error' => $e->getMessage()];
        }
    }
}
