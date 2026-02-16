<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ManagerController as Manager;
use App\Http\Controllers\Admin\JobApplicantController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Admin\TeamController;
use App\Career;
use App\Http\Controllers\Admin\MemberManageController;
use App\Http\Controllers\Admin\HelpLinkController;
use App\Http\Controllers\Admin\VendorPaymentController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SponsorshipController;
use Illuminate\Support\Facades\Artisan;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/test-command', function () {

    \Artisan::call('gigs:deactivate');

    $output = trim(\Artisan::output());

    if ($output === '') {
        $messages = ['ℹ️ Command executed, no output'];
    } else {
        $messages = explode("\n", $output);
    }

    return redirect()->back()->with('gig_messages', $messages);

})->name('test-command');

Route::get('privacy-policy',function(){
    return view('privacy-policy');
})->name('privacy-policy');
Route::get('refund-policy',function(){
    return view('refund-policy');
})->name('refund-policy');
Route::get('return-policy',function(){
    return view('return-policy');
})->name('return-policy');
Route::get('shipping-policy',function(){
    return view('shipping-policy');
})->name('shipping-policy');
Route::get('terms-policy',function(){
    return view('terms-policy');
})->name('terms-policy');
Route::get('deleteaccount',function(){
    return view('deleteaccount');
})->name('deleteaccount');
Route::get('user/email-verified/{id}','User\DashboardController@email_verified');
// Admin
Route::get('alpha','Admin\HomeController@index')->name('admin');
Route::post('alpha','Admin\HomeController@login')->name('admin.login');

Route::get('/studyIn', [LeadController::class, 'index']);
Route::get('/studyIn/privacy-policy', [LeadController::class, 'PrivacyPolicy']);
Route::post('/studyIn/submit', [LeadController::class, 'submit']);
Route::get('/studyIn/{teamSlug}', [LeadController::class, 'teamindex']);
Route::post('/studyIn/{teamSlug}/submit', [LeadController::class, 'teamsubmit']);
Route::get('/thankyou', function () {
    return view('thankyou');
})->name('thankyou');
Route::get('/studyIn/form', 'LeadController@form');

// playstore link 
Route::get('signin/{id}','Admin\HomeController@signin')->name('signin');

Route::get('admin/managers', [Manager::class, 'index'])->name('admin.managers');
Route::post('admin/manager/create',[Manager::class, 'create'])->name('admin.manager.create'); 
Route::post('admin/manager/delete',[Manager::class, 'delete'])->name('admin.manager.delete'); 
Route::get('admin/manager/login',[Manager::class, 'managerLogin'])->name('admin.manager.login'); 

Route::middleware(['Admin.Auth'])->prefix('admin')->namespace('Admin')->name('admin.')->group(function () {
    
    Route::get('extragig', 'ExtraGigController@index')->name('extragig.index');
    Route::get('extragig/create', 'ExtraGigController@create')->name('extragig.create');
    Route::post('extragig', 'ExtraGigController@store')->name('extragig.store');
    Route::get('extragig/{id}', 'ExtraGigController@show')->name('extragig.show');
    Route::get('extragig/{id}/edit', 'ExtraGigController@edit')->name('extragig.edit');
    Route::put('extragig/{id}', 'ExtraGigController@update')->name('extragig.update');
    Route::delete('extragig/{id}', 'ExtraGigController@destroy')->name('extragig.destroy');
    
       Route::get('applicants', 'JobApplicantController@index')->name('applicants.index');
Route::post('applicants/{id}/mark-called', [JobApplicantController::class, 'markAsCalled'])->name('applicants.mark-called');

Route::get('help',[HelpLinkController::class,'index'])->name('help.index');
        Route::post('help',[HelpLinkController::class,'store'])->name('help.store');

Route::get('wallpapers/create', 'WallpaperController@create');
Route::post('wallpapers/store', 'WallpaperController@store')->name('wallpapers.store');
Route::get('wallpapers/show', 'WallpaperController@show')->name('wallpapers.show');

     Route::get('bforms','HomeController@bformv')->name('bforms');
     Route::get('/bform/delete', 'HomeController@delete')->name('bform.delete');
    //  Route::post('bform/delete','HomeController@delete')->name('bform.delete');
  Route::post('bform/bulk-delete', 'HomeController@bulkDelete')->name('bform.bulkDelete');
     Route::get('create','EmployerController@create')->name('employer.create');
    Route::post('create','EmployerController@store')->name('employer.create');
    // Dashboard
    Route::get('dashboard','DashboardController@dashboard')->name('dashboard');
    Route::get('change-password','HomeController@changePassword')->name('changePassword');
    Route::post('change-password','HomeController@PasswordUpdate')->name('changePassword');
    Route::post('logout','HomeController@logout')->name('logout');

    // Campaigns
    Route::get('project','MissionController@index')->name('missions');
    Route::get('project/create','MissionController@creater')->name('mission.create');
    Route::post('project/create','MissionController@create')->name('mission.create');
    Route::post('project/editform','MissionController@editform')->name('mission.editform');
    Route::get('project/addform/{id}','MissionController@addform')->name('mission.addform');
    Route::put('project/updateform/{id}','MissionController@updateform')->name('mission.updateform');
    Route::post('storeForm','MissionController@storeForm')->name('mission.storeForm');
    Route::post('project/delete','MissionController@delete')->name('mission.delete');
    Route::get('project/applications/{id}','MissionController@applications')->name('mission.applications');
    Route::get('project/applications/accept/{id}','MissionController@accept')->name('mission.accept');
    Route::get('project/applications/reject/{id}','MissionController@reject')->name('mission.reject');
    Route::get('project/response/{id}','MissionController@response')->name('mission.response');
    Route::post('project/response/accept','MissionController@acceptResp')->name('mission.acceptResp');
    Route::post('project/response/reject','MissionController@rejectResp')->name('mission.rejectResp');
    Route::post('campaigns/make-mobile', 'MissionController@makeMobile')->name('mission.make-mobile');
    Route::post('campaigns/undo-mobile', 'MissionController@undoMobile')->name('mission.undo-mobile');
    Route::get('campaigns/projectstatus/{id}','MissionController@projectStatus')->name('mission.projecct_status');
    Route::get('edit-campaign/{id}', 'MissionController@EditProject')->name('mission.edit_project');
    Route::post('edit-campaign/{id}', 'MissionController@UpdateProject')->name('mission.update');

    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::get('/teams/{id}/edit', [TeamController::class, 'edit'])->name('teams.edit');
    Route::put('/teams/{id}', [TeamController::class, 'update'])->name('teams.update');
    Route::delete('/teams/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');
    Route::get('/teams/{id}/toggle-status', [TeamController::class, 'toggleStatus'])->name('teams.toggle-status');
    Route::get('/teams/{id}/leads', [TeamController::class, 'viewLeads'])->name('teams.leads');
    // View leads for a team
    Route::get('/studyin/teams/{teamSlug}/leads', [LeadController::class, 'teamLeads'])->name('studyin.team.leads');
    //Gig
    Route::get('gig', 'CampaignController@ShowAllCampaign')->name('campaign.all');
    Route::get('slot-gig', 'CampaignController@SlotCampaign')->name('campaign.slot');
    Route::get('priority-gig', 'CampaignController@PriorityCampaign')->name('campaign.priority');
    Route::get('feature-gig', 'CampaignController@FeatureCampaign')->name('campaign.feature');
    Route::post('pass-user/{id}','CampaignController@toggleUser')->name('campaign.pass-user');
    Route::get('pending-gig', 'CampaignController@pendings')->name('campaign.pendings');
    Route::get('backup-gig', 'CampaignController@BackupGig')->name('campaign.backup');
    Route::get('gig-log', 'CampaignController@ShowCampaignLog')->name('campaign.log');
    Route::get('create-gig', 'CampaignController@CreateCampaign')->name('campaign.create');
    Route::post('create-gig', 'CampaignController@StoreCampaign')->name('store.campaign');
    Route::get('edit-gig/{id}', 'CampaignController@EditCampaign')->name('campaign.edit');
    Route::post('edit-gig/{id}', 'CampaignController@UpdateCampaign')->name('update.campaign');
    Route::get('approve-gig/{id}','CampaignController@approveCampaign')->name('campaignp.approve');
    Route::get('reject-gig/{id}','CampaignController@rejectCampaign')->name('campaignp.reject');
    Route::post('gig-delete', 'CampaignController@DeleteCampaign')->name('campaign.delete');
    Route::post('backupgig-delete', 'CampaignController@DeleteBackupCampaign')->name('campaign.backupdelete');
    Route::get('gig-applications/{id}', 'CampaignController@Campaignapp')->name('campaign.app');
    Route::get('gig-applications/{jid}/approve/{uid}', 'CampaignController@Campaignapprove')->name('campaign.approve');
    Route::get('gig-applications/{jid}/reject/{uid}', 'CampaignController@Campaignreject')->name('campaign.reject');
    Route::get('gig-proofs/{jid}/view/{uid}','CampaignController@viewproof')->name('campaign.viewproof');
    Route::get('gig-proofs/{jid}/view/{uid}/accept','CampaignController@acceptproof')->name('campaign.acceptproof');
    Route::get('gig-proofs/{jid}/view/{uid}/reject','CampaignController@rejectproof')->name('campaign.rejectproof');
    Route::post('gig/make-mobile', 'CampaignController@makeMobile')->name('campaign.make-mobile');
    Route::post('gig/undo-mobile', 'CampaignController@undoMobile')->name('campaign.undo-mobile');
    Route::get('gig/details/{id}', 'CampaignController@details')->name('campaign.gig-details');
    Route::get('gig/gigstatus/{id}','CampaignController@statusCampaign')->name('campaign.status');
    Route::get('gig/showstatus/{id}', 'CampaignController@toggleShowStatus')->name('campaign.showstatus');
    Route::post('gig/toggle-status/{id}', 'CampaignController@toggleViewStatus')->name('campaign.toggleStatus');
    Route::post('gig/set-priority', 'CampaignController@setPriority')->name('campaign.set-priority');
    Route::post('/gigs/{id}/toggle-show-first', 'CampaignController@toggleShowFirst')->name('campaign.showfirst');
    Route::post('/gigs/{id}/toggle-show-second', 'CampaignController@toggleShowSecond')->name('campaign.showsecond');
    Route::post('/gigs/set-feature', 'CampaignController@setfeature')->name('campaign.setfeature');
    Route::post('/gigs/setslot', 'CampaignController@setslot')->name('campaign.setslot');
    // Single route for all slot operations
 Route::match(['POST', 'DELETE'], '/campaign/slots/{action?}/{id?}', 
        'CampaignController@handleSlots')->name('campaign.handle-slots');
    
    Route::get('gig/{id}/download-backup-proofs','CampaignController@export_excel_for_backup')->name('campaign.backup_accepted_proof');
    Route::get('gig/{id}/download-backup-rejectproofs','CampaignController@export_reject_excel_for_backup')->name('campaign.backup_rejected_proof');

    //campaign category
    Route::resource('campaign_category', 'CampaignCategoryController');

    //Projects
    Route::get('pending-project', 'JobController@pending')->name('job.pending');
    Route::get('all-project', 'JobController@all')->name('job.all');
    Route::post('approve-project', 'JobController@approve')->name('job.approve');
    Route::post('delete-project', 'JobController@delete')->name('job.delete');
    Route::post('project/make-mobile', 'JobController@makeMobile')->name('job.make-mobile');
    Route::post('project/undo-mobile', 'JobController@undoMobile')->name('job.undo-mobile');
    Route::get('project/internshipstatus/{id}','JobController@projectStatus')->name('job.campaign_status');
    Route::get('project/toggle-visibility/{id}', 'JobController@toggleVisibility')->name('job.toggle_visibility');


    //member manage
    Route::get('member', 'MemberManageController@ShowAllMember')->name('member.all');
    Route::get('member-create', 'MemberManageController@create')->name('member.create');
    Route::post('member-create', 'MemberManageController@store')->name('member.create');
        Route::post('member/update-balance', 'MemberManageController@updateBalance')->name('member.updateBalance');
    Route::get('pending-regs', 'MemberManageController@pending')->name('member.pending');
    Route::get('pending-regs/approve/{id}', 'MemberManageController@approve')->name('member.approve');
    Route::get('pending-regs/reject/{id}', 'MemberManageController@reject')->name('member.reject');
    Route::get('member/{id}', 'MemberManageController@ShowMemberDetails')->name('member.details');
    Route::post('member-update', 'MemberManageController@MemberUpdate')->name('member.update');
    Route::post('member-delete', 'MemberManageController@MemberDelete')->name('member.delete');
    Route::post('member-isBlocked', 'MemberManageController@MemberisBlocked')->name('member.isBlocked');
    Route::get('member-filter', 'MemberManageController@ShowAllMember')->name('member.filter');

    Route::get('withdraw-report/{id}', 'MemberManageController@WithdrawReport')->name('member.withdraw_report');
    Route::get('campaign-report/{id}', 'MemberManageController@CampaignReport')->name('member.campaign_report');
    Route::get('project-report/{id}', 'MemberManageController@projectReport')->name('member.project_report');
    Route::get('gig-report/{id}', 'MemberManageController@gigReport')->name('member.gig_report');
    Route::get('member/export/excel', 'MemberManageController@excel_export')->name('member.export');
    Route::get('member/export/referrals', 'MemberManageController@excel_referrals')->name('member.export.referrals');


    //Withdraw methods
    Route::get('withdraw', 'WithdrawController@index')->name('withdraw.index');
    Route::post('withdraw/store', 'WithdrawController@store')->name('withdraw.store');
    Route::put('withdraw/update/{id}', 'WithdrawController@update')->name('withdraw.update');
    Route::delete('withdraw/destroy', 'WithdrawController@destroy')->name('withdraw.destroy');
    Route::post('process-payout/{id}', 'WithdrawController@processPayout')->name('process-payout');
    
    
    Route::get('withdraw-filter', 'DashboardController@ShowWithdrawLog')->name('withdraw.filterupi');
    Route::get('withdraw-request', 'DashboardController@ShowWithdrawRequest')->name('show.withdraw.request');
    Route::get('withdraw-log', 'DashboardController@ShowWithdrawLog')->name('show.withdraw.log');
    Route::post('withdraw-approve', 'DashboardController@WithdrawApproved')->name('withdraw.approve');
    Route::post('withdraw-reject', 'DashboardController@WithdrawReject')->name('withdraw.reject');
    
    
    // Banner
    Route::get('banner', 'BannerController@index')->name('banner.index');
    Route::post('banner/store', 'BannerController@store')->name('banner.store');
    Route::put('banner/update/{id}', 'BannerController@update')->name('banner.update');
    Route::delete('banner/destroy', 'BannerController@destroy')->name('banner.destroy');
    

    // Excel Exports
    Route::get('project/export','JobController@export_excel')->name('project.export');
    Route::get('gig/export','CampaignController@export_excel')->name('gig.export');
    Route::get('gig/export/apps/{id}','CampaignController@export_apps')->name('gig.apps.export');
    Route::get('campaign/export','MissionController@export_excel')->name('campaign.export');
    Route::get('campaign/export/apps/{id}','MissionController@export_apps')->name('campaign.apps.export');
    Route::get('withdraw/export','WithdrawController@export_excel')->name('withdraw.export');
Route::get('gigapp/export-status', [MemberManageController::class, 'exportGigAppStatus'])->name('gigapp.export.status');

    // Employers
    Route::get('employers','EmployerController@index')->name('employers');
    Route::post('employer/login','EmployerController@login')->name('employer.login');
    Route::post('employer-delete', 'EmployerController@delete')->name('employer.delete');
    

    // Telecallings
    Route::get('telecallings','TelecallingController@index')->name('telecallings');
    Route::get('telecallings/create','TelecallingController@create')->name('telecalling.create');
    Route::post('telecallings/create','TelecallingController@createPost')->name('telecalling.create');
    Route::post('telecallings/delete','TelecallingController@delete')->name('telecalling.delete');
    Route::get('telecalling/applications/{id}','TelecallingController@applications')->name('telecalling.applications');
    Route::post('telecalling/distribute','TelecallingController@distribute')->name('telecalling.distribute');
    Route::post('telecalling/application/select','TelecallingController@select')->name('telecalling.select');
    Route::post('telecalling/application/reject','TelecallingController@reject')->name('telecalling.reject');
    Route::get('telecalling/application/view-data/{tid}/{uid}','TelecallingController@viewData')->name('telecalling.viewdata');
    Route::get('telecalling/application/view-feedback/{id}','TelecallingController@feedback')->name('telecalling.feedback');
    
    //careers
  Route::get('jobs', 'CareerController@index')->name('jobs.index');
 Route::get('jobs/create', 'CareerController@create')->name('jobs.create');
 Route::post('jobs/store', 'CareerController@store')->name('jobs.store');
 Route::get('jobs/{job}/edit', 'CareerController@edit')->name('jobs.edit');
 Route::put('jobs/{job}/update', 'CareerController@update')->name('jobs.update');
 Route::delete('jobs/{job}/destroy', 'CareerController@destroy')->name('jobs.destroy'); 
 
 //vendor
    Route::get('vendor/payment', [VendorPaymentController::class, 'showPaymentForm'])->name('show.vendor.payment.form');
        Route::post('vendor/payment', [VendorPaymentController::class, 'processPayment'])->name('vendor.paynow');

// Route::get('/sponsorships', [SponsorshipController::class, 'index'])->name('sponsorship.index');
    Route::get('sponsorships', [SponsorshipController::class, 'index'])->name('sponsorship.index');


});

    //   Route::get('sponsorships', 'SponsorshipController@index')->name('sponsorship.index');

Route::get('/', function () {
    return view('welcome');
})->name('welcome');
Route::get('bform/','BformController@bform')->name('bform');
Route::post('bform/','BformController@update')->name('bform.update');


Route::get('/digital', function () {
    return view('digital');
});
Route::get('/digital',function(){
    return view('digital');
})->name('digital');
Route::get('/gigworkers',function(){
    return view('gigworkers');
})->name('gigworkers');

Route::get('/GenerativeAI',function(){
    return view('GenerativeAI');
})->name('GenerativeAI');

Route::get('/businesses',function(){
    return view('businesses');
})->name('businesses');

Route::get('/careers', function () {
    // Fetch all jobs from the Career model
    $jobs = Career::all();
    
    // Pass the jobs data to the view
    return view('career', compact('jobs'));
});
Route::get('/jobs/apply','JobApplicantController@create')->name('jobs.apply');
Route::post('/jobs/apply', 'JobApplicantController@store')->name('jobs.store');
Route::get('/home', 'HomeController@index')->name('home');

// Non-authenticated Employer
Route::get('for-businesses','Employer\HomeController@to_register')->name('employer.for-businesses');
Route::post('for-businesses','Employer\HomeController@register')->name('employer.register');
Route::get('business/login','Employer\HomeController@to_login')->name('employer.login');
Route::get('employer/verify-email','Employer\HomeController@resendemail')->name('employer.verify.email')->middleware(['employerAuth']);
Route::post('employer/verify-email','Employer\HomeController@brand')->name('employer.verify.emailr')->middleware(['employerAuth']);
Route::get('employer/brand','Employer\DashboardController@brand')->name('employer.brand')->middleware(['employerAuth','empEmail']);
Route::post('employer/brand','Employer\DashboardController@savecompany')->name('employer.save.company')->middleware(['employerAuth','empEmail']);
Route::post('business/login','Employer\HomeController@login')->name('employer.login');
Route::get('employer/logout','Employer\HomeController@logout')->name('employer.logout')->middleware(['employerAuth']);

// Truecaller
Route::post('truecaller','TrueCallerController@login')->name('truecaller.login');

//World Controller
Route::post('/getstates','WorldController@states')->name('world.states');
Route::post('getcities','WorldController@cities')->name('world.cities');

// Employer
Route::middleware(['employerAuth','empEmail','BrandCheck'])->namespace('Employer')->prefix('employer')->name('employer.')->group(function(){
    Route::get('dashboard','DashboardController@dashboard')->name('dashboard');
    Route::get('profile','DashboardController@profile')->name('profile');
    Route::post('profile','DashboardController@update_profile')->name('profile');
    Route::post('profile-image','DashboardController@upload_profile_image')->name('profile_image.update');
    Route::get('change-pass','DashboardController@change_passr')->name('changepass');
    Route::post('change-pass','DashboardController@change_pass')->name('changepass');
    
    Route::get('extragig', 'ExtraEmpGigController@index')->name('extragig.index');
    Route::get('extragig/create', 'ExtraEmpGigController@create')->name('extragig.create');
    Route::post('extragig', 'ExtraEmpGigController@store')->name('extragig.store');
    Route::get('extragig/{id}', 'ExtraEmpGigController@show')->name('extragig.show');
    Route::get('extragig/{id}/edit', 'ExtraEmpGigController@edit')->name('extragig.edit');
    Route::put('extragig/{id}', 'ExtraEmpGigController@update')->name('extragig.update');
    Route::delete('extragig/{id}', 'ExtraEmpGigController@destroy')->name('extragig.destroy');
    
    Route::get('projects','JobController@manage')->name('job.manage');
    Route::get('projects/post','JobController@postr')->name('job.post');
    Route::post('projects/post','JobController@post')->name('job.post');
    Route::post('projects/post/benefits','JobController@postbene')->name('job.benefits');
    Route::get('projects/post/confirmation','JobController@confirmation')->name('job.confirmation');
    Route::get('project/edit/{id}','JobController@editr')->name('job.edit');
    Route::post('project/edit/{id}','JobController@edit')->name('job.edit');
    Route::get('project/delete/{id}','JobController@delete')->name('job.delete');
    Route::get('project/applications/{id}','JobController@applications')->name('job.applications');
    Route::get('project/applications/{id}/shortlisteds','JobController@shortlisteds')->name('job.shortlisteds');
    Route::get('project/applications/{id}/shortlist/{uid}','JobController@shortlist')->name('job.shortlist');
    Route::post('project/applications/shortlistall','JobController@shortlistall')->name('job.shortlistall');
    Route::get('project/applications/{id}/reject/{uid}','JobController@reject')->name('job.reject');
    Route::post('project/applications/rejectall','JobController@rejectall')->name('job.rejectall');
    Route::get('project/applications/{id}/select/{uid}','JobController@select')->name('job.select');
    Route::post('project/applications/selectall','JobController@selectall')->name('job.selectall');
    Route::get('project/applications/{id}/selecteds','JobController@selecteds')->name('job.selecteds');
    Route::get('project/applications/{jid}/{uid}/issue_certificate','JobController@issue_certificate')->name('job.issue_certificate');
    Route::post('project/applications/{jid}/payout','JobController@payout')->name('job.payout');
    Route::get('project/applications/{jid}/{uid}/proofs','JobController@proofs')->name('job.proofs');
    Route::get('project/{id}/download-proofs','JobController@export_excel')->name('job.eproof');
    Route::get('project/applications/{jid}/{uid}/answers','JobController@answers')->name('job.answers');
    Route::get('project/{id}/exportapps','JobController@exportapps')->name('job.exportapps');
    Route::get('project/{id}/exportsl','JobController@exportsl')->name('job.exportsl');
    Route::get('pay-u-money-view', 'JobController@payUMoneyView')->name('payu');
    Route::post('pay-u-response/{id}', 'JobController@payUResponse')->name('pay.u.response'); // Response handling route
    Route::post('pay-u-cancel', 'JobController@payUCancel')->name('pay.u.cancel');
    
    Route::get('influencercampaign','InfluencerCampaignController@index')->name('influencercampaign.index');
    Route::get('influencercampaign/create','InfluencerCampaignController@creater')->name('influencercampaign.create');
    Route::post('influencercampaign/create','InfluencerCampaignController@create')->name('influencercampaign.create');
    Route::get('influencercampaign/edit/{id}', 'InfluencerCampaignController@editer')->name('influencercampaign.editer');
    Route::post('influencercampaign/edit/{id}','InfluencerCampaignController@edit')->name('influencercampaign.edit');
    Route::post('influencercampaign/delete','InfluencerCampaignController@delete')->name('influencercampaign.delete');
    Route::get('/influencer-campaign/{id}/status-history', 'InfluencerCampaignController@statusHistory')->name('influencercampaign.statushistory');
    Route::get('/influencer-campaign/{id}/influencer-data/{manager}', 'InfluencerCampaignController@showInfluencerData')->name('influencercampaign.influencerdata');

    Route::get('gigs','GigController@manage')->name('campaign.manage');
    Route::get('gigs/create','GigController@creater')->name('campaign.create');
    Route::post('gigs/create','GigController@create')->name('campaign.create');
     Route::get('gigs/edit','GigController@editer')->name('campaign.editer');
    Route::post('gigs/edit','GigController@edit')->name('campaign.edit');
    Route::get('gig/{id}/applications','GigController@applications')->name('gig.applications');
    Route::post('gig/delete','GigController@delete')->name('gig.delete');
    Route::get('gig/{jid}/applications/{uid}/approve','GigController@approveApp')->name('campaign.approve');
    Route::get('gig/{jid}/applications/{uid}/unapprove','GigController@unapproveApp')->name('campaign.unapprove');
    Route::get('gig/{jid}/applications/{uid}/reject','GigController@rejectApp')->name('campaign.reject');
    Route::get('gig/{jid}/applications/{uid}/view-proof','GigController@viewproof')->name('campaign.viewproof');
    Route::get('gig/{jid}/applications/{uid}/view-proof/accept','GigController@acceptproof')->name('campaign.acceptproof');
    Route::get('gig/{jid}/applications/{uid}/view-proof/reject','GigController@rejectproof')->name('campaign.rejectproof');
    Route::get('gig/{id}/download-proofs','GigController@export_excel')->name('campaign.eproof');
    Route::get('gig/{id}/download-rejectproofs','GigController@export_reject_excel')->name('campaign.rejectedproof');
    Route::get('gig/{id}/edit','GigController@edit')->name('gig.edit');
    Route::post('gig/{id}/editp','GigController@editp')->name('gig.editp');
    Route::get('gig/{id}/exportapps','GigController@exportapps')->name('gig.exportapps');
    
    Route::post('gig/applications/approveAll','GigController@approveAll')->name('campaign.approveall');
    Route::post('gig/applications/rejectAll','GigController@rejectAll')->name('campaign.rejectall');
    Route::post('gig/applications/approveAllForRejected','GigController@approveAllForRejected')->name('campaign.approveallforrejected');
    Route::post('gig/applications/rejectAllForApproved','GigController@rejectAllForApproved')->name('campaign.rejectallforapproved');
    Route::get('gig/{jid}/applications/{uid}/viewedproof','GigController@viewproof_after_reject_accept')->name('campaign.viewedproof');
    Route::post('gig/applications/approveAllpro','GigController@approveAllpro')->name('campaign.approveallpro');

    // Campaigns
    Route::get('campaigns','CampaignController@index')->name('missions');
    Route::post('campaign/delete','CampaignController@delete')->name('mission.delete');
    Route::get('campaign/applications/{id}','CampaignController@applications')->name('mission.applications');
    Route::get('campaign/applications/accept/{id}','CampaignController@accept')->name('mission.accept');
    Route::get('campaign/applications/reject/{id}','CampaignController@reject')->name('mission.reject');
    Route::get('campaign/response/{id}','CampaignController@response')->name('mission.response');
    Route::post('campaign/response/accept','CampaignController@acceptResp')->name('mission.acceptResp');
    Route::post('campaign/response/reject','CampaignController@rejectResp')->name('mission.rejectResp');
     Route::get('/questions', 'QuestionController@index')->name('questions.index');
Route::get('/questions/create', 'QuestionController@create')->name('questions.create');
Route::post('/questions', 'QuestionController@store')->name('questions.store');
Route::get('/questions/{id}', 'QuestionController@show')->name('questions.show');
Route::get('/questions/{id}/edit', 'QuestionController@edit')->name('questions.edit');
Route::put('/questions/{id}', 'QuestionController@update')->name('questions.update');
Route::delete('/questions/{id}', 'QuestionController@destroy')->name('questions.destroy');
Route::get('/employer/questions/answers/{campaign_id}', 'QuestionController@viewAnswers')->name('questions.answers');
Route::post('/add-balance', 'QuestionController@addBalance')->name('add-balance');
Route::post('/answer/status-update', 'QuestionController@updateStatus')->name('answer.update-status');
Route::post('/referral_evaluate', 'QuestionController@referralStatus')->name('referral_evaluate');



Route::get('/cam_description', 'CampaignDescriptionController@index')->name('campaign-descriptions.index');
Route::get('/cam_description/create', 'CampaignDescriptionController@create')->name('campaign-descriptions.create');
Route::post('/cam_description', 'CampaignDescriptionController@store')->name('campaign-descriptions.store');
Route::get('/cam_description/{id}/edit', 'CampaignDescriptionController@edit')->name('campaign-descriptions.edit');
Route::put('/cam_description/{id}', 'CampaignDescriptionController@update')->name('campaign-descriptions.update');
Route::delete('/cam_description/{id}', 'CampaignDescriptionController@destroy')->name('campaign-descriptions.destroy');
Route::post('/campaign-description/toggle-status/{id}', 'CampaignDescriptionController@toggleStatus')->name('campaignDescriptions.toggleStatus');

    Route::get('collect-data', 'CollectDataController@create');
    Route::get('collected-data', 'CollectDataController@show')->name('collected-data');
    Route::post('collect-data/store', 'CollectDataController@store');

});
Route::post('/employer/influencer/{id}/update-status', 'Employer\InfluencerCampaignController@updateStatus')
    ->name('employer.influencercampaign.updateStatus');
Route::post('employer/influencer/bulk-update-status', 'Employer\InfluencerCampaignController@bulkUpdateStatus')
    ->name('employer.influencercampaign.bulkUpdateStatus');
Route::post('/employer/influencer/{id}/UploadLiveStatus', 'Employer\InfluencerCampaignController@UploadLiveStatus')
    ->name('employer.influencercampaign.UploadLiveStatus');

Route::get('employer/email-not-verified',function(){
    return view('employer.pages.text_email_verify');
})->name('employer.email.verify');

// Project
Route::get('projects','ProjectController@list')->name('projects');
Route::get('project/{id}','ProjectController@details')->name('job.details');
Route::post('project/apply','ProjectController@apply')->name('job.apply');
Route::post('project/location','ProjectController@loc')->name('job.location');
Route::post('project/category','ProjectController@cat')->name('job.cat');
Route::post('project/proof','ProjectController@proofs')->name('job.proof');

// Gigs
Route::get('gigs','GigController@list')->name('gigs');
Route::get('gig/details/{id}','GigController@details')->name('campaign.details');
Route::post('gig/details/apply','GigController@apply')->name('campaign.apply');
Route::get('gigs/cat/{id}','GigController@cats')->name('campaign.cat');

// Gig proofs
Route::post('gig/proof/fb','GigController@prooffb')->name('campaign.prooffb');
Route::post('gig/proof/wa','GigController@proofwa')->name('campaign.proofwa');
Route::post('gig/proof/insta','GigController@proofinsta')->name('campaign.proofinsta');
Route::post('gig/proof/yt','GigController@proofyt')->name('campaign.proofyt');
Route::post('gig/proof/instap','GigController@proofinstap')->name('campaign.proofinstap');
Route::post('gig/proof/os','GigController@proofos')->name('campaign.proofos');
Route::post('gig/proof/ar','GigController@proofar')->name('campaign.proofar');
Route::post('gig/proof/ls','GigController@proofls')->name('campaign.proofls');

// Applicant View
Route::get('users/{id}','JobController@selecteds')->name('applicant.view');
Route::get('users/{id}/print','JobController@selecteds')->name('print.view');

// Campaigns
Route::get('campaigns','CampaignController@list')->name('campaigns');
Route::get('campaign/details/{id}','CampaignController@details')->name('mission.details');
Route::post('campaign/apply','CampaignController@apply')->name('mission.apply')->middleware(['auth','verified']);
Route::post('campaign/submit-response','CampaignController@responser')->name('campaign.responser')->middleware(['auth','verified']);
Route::get('campaign/submit-responsea/{id}/{uid}','CampaignController@responsera')->name('campaign.responsera');
Route::post('campaign/submit/{id}/{cid}','CampaignController@response')->name('campaign.response')->middleware(['auth','verified']);


// Users
Route::get('user/mobile-not-verified','User\DashboardController@mobileNotVerified')->name('user.mobile-not-ver')->middleware(['auth','verified']);
Route::get('user/verify-mobile','User\DashboardController@verifyMobiler')->name('user.verify-mobile')->middleware(['auth','verified']);
Route::post('user/verify-mobile','User\DashboardController@verifyMobile')->name('user.verify-mobilep')->middleware(['auth','verified']);
Route::middleware(['auth'])->namespace('User')->prefix('user')->name('user.')->group(function(){
    Route::get('app-download','DashboardController@download')->name('download_app');
    Route::get('dashboard','DashboardController@dashboard')->name('dashboard');
    Route::get('resume','DashboardController@resume')->name('resume');
    Route::post('edu-update','DashboardController@eduUpdate')->name('edu-update');
    Route::post('exp-update','DashboardController@expUpdate')->name('exp-update');
    Route::post('proj-update','DashboardController@projUpdate')->name('proj-update');
    Route::post('skill-update','DashboardController@skillUpdate')->name('skill-update');
    Route::post('hobby-update','DashboardController@hobbyUpdate')->name('hobby-update');
    Route::post('ach-update','DashboardController@achUpdate')->name('ach-update');
    Route::post('social-update','DashboardController@socialUpdate')->name('social-update');
    Route::get('edu-delete/{id}','DashboardController@eduDelete')->name('edu-delete');
    Route::get('exp-delete/{id}','DashboardController@expDelete')->name('exp-delete');
    Route::get('proj-delete/{id}','DashboardController@projDelete')->name('proj-delete');
    Route::get('skill-delete/{id}','DashboardController@skillDelete')->name('skill-delete');
    Route::get('profile','DashboardController@profile')->name('profile');
    Route::post('profile','DashboardController@updateProfile')->name('profile');
    Route::get('change-pass','DashboardController@changepwr')->name('changePassword');
    Route::post('change-pass','DashboardController@updatePassword')->name('changePassword');

    // Withdraw
    Route::get('withdraw','DashboardController@ShowWithdrawMethod')->name('withdraw');
    Route::get('withdraw-log', 'DashboardController@ShowWithdrawLog')->name('show_withdraw_log');
    Route::post('withdraw-preview', 'DashboardController@WithdrawPreview')->name('withdraw_preview');
    Route::post('withdraw-confirm', 'DashboardController@WithdrawConfirm')->name('withdraw_confirm');
    Route::get('logout','DashboardController@logout')->name('logout');

    Route::get('projects','DashboardController@projects')->name('projects.show');

    Route::get('gigs','DashboardController@gigs')->name('gigs.show');

    Route::get('campaigns','DashboardController@campaigns')->name('campaigns.show');
    
   
});

//User View
Route::post('acc_details',"RazorpayController@create_contact");
Route::get('users/{id}','ApplicantController@index')->name('applicant.view');
Route::get('users/{id}/print-resume','ApplicantController@printv')->name('print.view');
Route::get('users/{id}/print-pdf','ApplicantController@print')->name('print.pdf');

//Certificate Controller
Route::get('certificate/{jid}/user/{uid}/view','ApplicantController@printc')->name('certificate.print');


//Manager Routes
Route::get('manager/users/export/excel','Admin\MemberManageController@excel_export')->name('manager.member.export');
Route::get('manager/users/export/excel/ref','Admin\MemberManageController@excel_referrals')->name('manager.member.export.referrals');
Route::post('manager/create','Manager\HomeController@create')->name('manager.create');
Route::get('manager/register','Manager\HomeController@register')->name('manager.register');
Route::get('manager/login','Manager\HomeController@loginr')->name('manager.loginr');
Route::post('manager/login','Manager\HomeController@login')->name('manager.login');
Route::middleware(['Manager'])->prefix('manager')->name('manager.')->namespace('Manager')->group(function(){
    Route::get('dashboard','MainController@dashboard')->name('dashboard');
    Route::get('pending-projects','MainController@pendingjobs')->name('pendingjobs');
    Route::get('all-projects','MainController@jobAll')->name('jobs.all');
    Route::post('pending-projects/approve','MainController@jobApprove')->name('job.approve');
    Route::post('pending-projects/reject','MainController@jobReject')->name('job.delete');
    Route::get('pending-gigs','MainController@pendingGigs')->name('gigs.pending');
    Route::get('all-gigs','MainController@allGigs')->name('gigs.all');
    Route::get('create-gigs','MainController@createGig')->name('gigs.create');
    Route::post('create-gigs','MainController@storeGig')->name('gig.create');
    Route::get('approve-campaign/{id}','MainController@approveCampaign')->name('campaign.approve');
    Route::get('reject-campaign/{id}','MainController@rejectCampaign')->name('campaign.reject');
    Route::post('influencercampaign/update-status', 'MainController@updateStatus')->name('influencercampaign.updateStatus');
    Route::post('/influencer-campaign/upload-excel', 'MainController@uploadExcel')->name('influencercampaign.uploadExcel');
    Route::get('/campaign/{id}/profiles', 'MainController@viewProfiles')->name('influencercampaign.viewProfiles');
    Route::post('/update-content-status', 'MainController@updateContentStatus')->name('updateContentStatus');
    Route::post('/upload-file', 'MainController@uploadFile')->name('uploadFile');

    // Campaigns
    Route::get('campaigns','CampaignController@index')->name('missions');
    Route::get('campaign/create','CampaignController@creater')->name('mission.create');
    Route::post('campaign/create','CampaignController@create')->name('mission.create');
    Route::post('storeForm','CampaignController@storeForm')->name('mission.storeForm');
    Route::post('campaign/delete','CampaignController@delete')->name('mission.delete');
    Route::get('campaign/applications/{id}','CampaignController@applications')->name('mission.applications');
    Route::get('campaign/applications/accept/{id}','CampaignController@accept')->name('mission.accept');
    Route::get('campaign/applications/reject/{id}','CampaignController@reject')->name('mission.reject');
    Route::get('campaign/response/{id}','CampaignController@response')->name('mission.response');
    Route::post('campaign/response/accept','CampaignController@acceptResp')->name('mission.acceptResp');
    Route::post('campaign/response/reject','CampaignController@rejectResp')->name('mission.rejectResp');

    // Employers
    Route::get('employers','EmployerController@index')->name('employers');
    Route::post('employer/login','EmployerController@login')->name('employer.login');

    // Telecallings
    Route::get('telecallings','TelecallingController@index')->name('telecallings');
    Route::get('telecallings/create','TelecallingController@create')->name('telecalling.create');
    Route::post('telecallings/create','TelecallingController@createPost')->name('telecalling.create');
    Route::post('telecallings/delete','TelecallingController@delete')->name('telecalling.delete');
    Route::get('telecalling/applications/{id}','TelecallingController@applications')->name('telecalling.applications');
    Route::post('telecalling/distribute','TelecallingController@distribute')->name('telecalling.distribute');
    Route::post('telecalling/application/select','TelecallingController@select')->name('telecalling.select');
    Route::post('telecalling/application/reject','TelecallingController@reject')->name('telecalling.reject');
    Route::get('telecalling/application/view-data/{tid}/{uid}','TelecallingController@viewData')->name('telecalling.viewdata');
    Route::get('telecalling/application/view-feedback/{id}','TelecallingController@feedback')->name('telecalling.feedback');

    
    Route::get('logout','HomeController@logout')->name('logout');
});
// Manager Auth Routes
// Route::group(['prefix' => 'staff'], function () {
//     Route::get('login', 'Auth\StaffLoginController@showLoginForm')->name('staff.login');
//     Route::post('login', 'Auth\StaffLoginController@login');

//     Route::get('register', 'Auth\StaffRegisterController@showRegisterForm')->name('staff.register');
//     Route::post('register', 'Auth\StaffRegisterController@register');

//     Route::post('logout', 'Auth\StaffLoginController@logout')->name('staff.logout');

//     Route::group(['middleware' => 'auth:staff'], function () {
//         Route::get('dashboard', 'Staff\DashboardController@index')->name('staff.dashboard');
//     });
// });

// routes/web.php
// routes/web.php
Route::get('/fetch-conversions', 'ConversionController@fetchConversions');



Route::get('/sponsorship', 'SponsorshipController@create')->name('sponsorship.create');
Route::post('/sponsorship', 'SponsorshipController@store')->name('sponsorship.store');
Route::delete('/sponsorships/delete', 'SponsorshipController@bulkDelete')->name('sponsorships.delete');
Route::delete('/sponsorships/{id}', 'SponsorshipController@destroy')->name('sponsorships.destroy');



// TEST
// Route::get('test','TestController@test');
Route::get('/acc_details',"RazorpayController@create_contact");
Route::post('/acc_details',"RazorpayController@add_contact");
Route::get('/givereward/{id}/{amt}',"RazorpayController@givereward");

Route::get('/send-simple-email', [EmailController::class, 'sendSimpleEmail'])->name('send.simple.email');


Route::get('/upload', [ImageController::class, 'create'])->name('images.create');
Route::post('/upload', [ImageController::class, 'store'])->name('images.store');
Route::get('/uploads/{filename}', [ImageController::class, 'show'])->name('images.show');

Route::get('/form', 'FormController@showForm')->name('form.show');
Route::post('/form', 'FormController@submitForm')->name('form.submit');

Route::get('/check-upload', function () {
    return [
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size')
    ];
});


