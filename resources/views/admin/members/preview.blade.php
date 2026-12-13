<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $member->full_name }} — Member Profile</title>
</head>
<body>
    <div class="profile-print-controls" style="max-width: 1100px; margin: 24px auto 16px; display: flex; justify-content: space-between; gap: 16px; font-family: Arial, sans-serif;">
        <a href="{{ route('filament.admin.resources.members.index') }}" style="color: #374151; text-decoration: none; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px;">Back to Members</a>
        <button type="button" onclick="window.print()" style="color: #fff; background: #b8862f; border: 0; border-radius: 8px; padding: 10px 14px; font-weight: 700; cursor: pointer;">Print Profile</button>
    </div>

    <x-member-profile-summary :member="$member" :is-admin="true" />
</body>
</html>
