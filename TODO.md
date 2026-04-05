# JUMBARA Profile Page Modernization - TODO

## Approved Plan Steps (Status: [IN PROGRESS])

### Phase 1: Backend Updates
- [✅] **Step 1**: Update `app/Models/User.php` - Ensure `phone` in `$fillable`
- [✅] **Step 2**: Update `app/Http/Controllers/ProfileController.php` - Load team data, create `$profileData` with user+team info for ketua (incl. status, member_count)
- [ ] **Step 3**: Update `app/Http/Requests/ProfileUpdateRequest.php` if needed

### Phase 2: Frontend Redesign (edit.blade.php)
- [✅] **Step 4**: Redesign `resources/views/profile/edit.blade.php`:
  | Hero card + avatar
  | 2-col layout (left: ketua info display; right: forms)
  | Floating labels, icons (FA), PMI colors + blue accents
  | Responsive mobile-first
- [✅] **Step 5**: Add AJAX for profile/password updates (fetch, CSRF, loading, modern toasts)

### Phase 3: Cleanup & Redirects
- [✅] **Step 6**: Deprecate `profile/show.blade.php` & partials - Update navbar/controller to use edit
- [✅] **Step 7**: Test & clear caches (`php artisan route:clear view:clear`)

### Phase 4: Verification
- [ ] **Step 8**: Test ketua login: team data (incl status, members), AJAX updates, responsive
- [ ] **Step 9**: Mark complete, attempt_completion

**Next Step: Phase 1 Step 1**

