<?php

namespace App\Http\Controllers;

use App\Models\AbstractSubmission;
use App\Models\Membership;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    /**
     * Download or view Abstract PDF summary
     */
    public function downloadAbstractPdf(int $id)
    {
        $abstract = AbstractSubmission::findOrFail($id);
        
        $pdf = Pdf::loadView('prints.abstract_pdf', compact('abstract'));
        
        return $pdf->download("Abstract-{$abstract->printno}.pdf");
    }

    /**
     * Download or view Member Certificate/Badge PDF
     */
    public function downloadMemberBadge(int $id)
    {
        $member = Membership::findOrFail($id);

        $pdf = Pdf::loadView('prints.member_badge', compact('member'));

        return $pdf->stream("Badge-{$member->memberid}.pdf");
    }
}
