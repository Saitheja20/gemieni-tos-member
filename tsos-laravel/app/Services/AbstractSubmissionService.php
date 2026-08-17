<?php

namespace App\Services;

use App\Models\AbstractSubmission;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AbstractSubmissionService
{
    /**
     * Store a new abstract submission (handling year-agnostic logic)
     */
    public function createSubmission(array $data): AbstractSubmission
    {
        // 1. Determine Abstract Category Name
        $abstractFor = $this->resolveAbstractForCategory($data);

        // 2. Clean Description (stripping sensitive or unescaped characters)
        $description = str_replace(['\'', '"', ',', ';', '<', '>'], '', $data['description'] ?? '');

        // 3. Count total submissions for unique sequential ID generation
        $totalCount = AbstractSubmission::count() + 1;
        $year = date('Y');
        $randomId = "ABS{$year}{$totalCount}";

        $lastId = AbstractSubmission::max('id') ?? 0;
        $nextId = $lastId + 1;
        $printNo = "TOS" . date("my") . $nextId;

        // 4. Combine co-author membership IDs
        $coMember1 = ($data['membership1'] ?? '') . ($data['membership_number'] ?? '');
        $coMember2 = ($data['membership2'] ?? '') . ($data['membership_number1'] ?? '');
        $coMember3 = ($data['membership3'] ?? '') . ($data['membership_number2'] ?? '');
        $coMember4 = ($data['membership4'] ?? '') . ($data['membership_number3'] ?? '');
        $coMember5 = ($data['membership5'] ?? '') . ($data['membership_number4'] ?? '');
        $coMember6 = ($data['membership6'] ?? '') . ($data['membership_number5'] ?? '');

        $submission = AbstractSubmission::create([
            'email_officer'          => $data['email'] ?? null,
            'postgraduate'           => $data['postgraduate'] ?? null,
            'abstracttitle'          => $data['abstracttitle'],
            'mnnumber'               => $data['TOS_Membership_Number'] ?? null,
            'papersession'           => $data['PaperSession'] ?? null,
            'grand_rounds'           => $data['grand_rounds'] ?? null,
            'poster_session'         => $data['poster_session'] ?? null,
            'residents_only'         => $data['residents_only'] ?? null,
            'video_session'          => $data['Video_session'] ?? null,
            'non_competitive'        => $data['non_competitive'] ?? null,
            'Instruction_Course'     => $data['Instruction_Course'] ?? null,
            'Skills_transfer_course' => $data['Skills_transfer_course'] ?? null,
            'Chief_Author'           => $data['Chief_Author'],
            'TOS_Membership_Number'  => $data['TOS_Membership_Number'] ?? null,
            'address'                => $data['address'] ?? null,
            'phone'                  => $data['phone'] ?? null,
            'email'                  => $data['email'] ?? null,
            'dob'                    => $data['dob'] ?? null,
            'age'                    => $data['age'] ?? null,
            'co_authors_name'        => $data['co_authors_name'] ?? null,
            'membership_number'      => $coMember1,
            'co_authors_name1'       => $data['co_authors_name1'] ?? null,
            'membership_number1'     => $coMember2,
            'co_authors_name2'       => $data['co_authors_name2'] ?? null,
            'membership_number2'     => $coMember3,
            'co_authors_name3'       => $data['co_authors_name3'] ?? null,
            'membership_number3'     => $coMember4,
            'co_authors_name4'       => $data['co_authors_name4'] ?? null,
            'membership_number4'     => $coMember5,
            'co_authors_name5'       => $data['co_authors_name5'] ?? null,
            'membership_number5'     => $coMember6,
            'description'            => $description,
            'pgCollegeName'          => $data['pgCollegeName'] ?? null,
            'pgyear'                 => $data['pgyear'] ?? null,
            'sessionlink'            => $data['sessionlink'] ?? null,
            'curr_date'              => date("m/d/y"),
            'printno'                => $printNo,
            'status'                 => 0,
            'random_id'              => $randomId,
            'abstractfor'            => $abstractFor,
            'councilno'              => $data['councilno'] ?? null,
        ]);

        // 5. Trigger SMS Notification
        if (!empty($submission->phone)) {
            $this->sendConfirmationSms($submission->phone, $abstractFor);
        }

        return $submission;
    }

    private function resolveAbstractForCategory(array $data): string
    {
        if (!empty($data["PaperSession"])) return "P Ramchander Free Paper Session";
        if (!empty($data["grand_rounds"])) return "V V Ramana Rao Grand Rounds";
        if (!empty($data["poster_session"])) return "Manoj Mathur Poster Session";
        if (!empty($data["residents_only"])) return "N Subramanya Reddy Free Paper Session for Residents";
        if (!empty($data["Video_session"])) return "Swarup Video Session";
        if (!empty($data["non_competitive"])) return "Non-competitive Free Paper Session";
        if (!empty($data["Instruction_Course"])) return "Instruction Course";
        if (!empty($data["Skills_transfer_course"])) return "Skills Transfer Course";

        return "General Submission";
    }

    private function sendConfirmationSms(string $phone, string $abstractFor): void
    {
        $message = "Dear Doctor, Thank you for submitting the abstract for {$abstractFor} for presentation at EYECON. It will undergo the due process of peer review and the results will be informed to you. - TOSHYD";
        
        try {
            Http::get('http://tran.rocktwosms.com/api.php', [
                'username'   => 'tsos',
                'password'   => 'Tsos@123',
                'to'         => $phone,
                'from'       => 'TOSCON',
                'message'    => urlencode($message),
                'PEID'       => '1701167956335129275',
                'templateid' => '1707174672198524205',
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to send abstract confirmation SMS: " . $e->getMessage());
        }
    }
}
