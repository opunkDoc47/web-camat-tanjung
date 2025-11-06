<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\AjuanMasyarakat;

class AdminViewComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // Get count of new ajuan masyarakat (status = 'baru')
        $newAjuanCount = AjuanMasyarakat::where('status', 'baru')->count();
        
        $view->with('newAjuanCount', $newAjuanCount);
    }
}