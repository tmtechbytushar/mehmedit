<?php

declare(strict_types=1);

namespace App\Filament;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;

/** Draws the avatar locally, so admin names are not sent to an outside avatar service. */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        $initial = e(mb_strtoupper(mb_substr((string) $record->getAttribute('name'), 0, 1)));

        return 'data:image/svg+xml;base64,'.base64_encode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" fill="#0b4a36"/>'
            .'<text x="20" y="27" text-anchor="middle" font-family="system-ui" font-size="18" fill="#fff">'.$initial.'</text></svg>'
        );
    }
}
