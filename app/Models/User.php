<?php

namespace App\Models;

use App\Enums\Locale;
use App\Models\Builder\UserBuilder;
use App\Observers\UserObserver;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\HasBuilder;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $uniqueid
 * @property string $email
 * @property string $emails
 * @property Locale $locale
 * @property string|null $emails
 * @property Carbon|null $login_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[ObservedBy(UserObserver::class)]
#[Fillable(['name', 'uniqueid', 'email', 'emails', 'locale', 'login_at'])]
class User extends Authenticatable implements HasLocalePreference
{
    /**
     * @use HasFactory<UserFactory>
     * @use HasBuilder<UserBuilder>
     * */
    use HasBuilder, HasFactory, Notifiable, SoftDeletes;

    protected static string $builder = UserBuilder::class;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'admin' => 'boolean',
            'locale' => Locale::class,
            'login_at' => 'datetime',
        ];
    }

    /**
     * Get the user's preferred locale.
     */
    public function preferredLocale(): string
    {
        return $this->locale->value;
    }

    /**
     * Get the user's initials.
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    /**
     * Get the user's scope.
     *
     * @return Attribute<string, never>
     */
    protected function scope(): Attribute
    {
        return Attribute::make(
            get: fn () => Str::after($this->uniqueid, '@'),
        );
    }

    /**
     * Scope a query to only include admin users.
     *
     * @param  Builder<User>  $query
     */
    #[Scope]
    protected function admin(Builder $query): void
    {
        $query->where('admin', true);
    }
}
