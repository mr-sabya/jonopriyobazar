<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentOption;
use App\Models\Order;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** Order::payment_option and Order::status are enums, so views must not treat them as plain strings or numbers. */
class PaymentOptionViewsTest extends TestCase
{
    public function test_payment_option_is_cast_to_the_enum(): void
    {
        $order = new Order(['payment_option' => 'wallet']);

        $this->assertSame(PaymentOption::WALLET, $order->payment_option);
        // An enum never equals a string, which is what broke the order lists.
        $this->assertFalse($order->payment_option == 'wallet');
        $this->assertSame('wallet', $order->payment_option->value);
    }

    public function test_views_do_not_compare_or_print_the_enum_as_a_string(): void
    {
        $offenders = [];

        foreach (File::allFiles(resource_path('views')) as $file) {
            $code = File::get($file->getPathname());

            if (preg_match('/\$order->payment_option\s*(==|===|!=)\s*[\'"]/', $code)
                || preg_match('/ucfirst\(\$order->payment_option\)/', $code)
                || preg_match('/\{\{\s*\$order->payment_option\s*\}\}/', $code)
                || preg_match('/->where\(\'payment_option\'/', $code)) {
                $offenders[] = $file->getRelativePathname();
            }
        }

        $this->assertSame([], $offenders, 'Use ->value, ->label() or ->shortLabel() on payment_option.');
    }

    public function test_status_badge_renders_from_the_enum(): void
    {
        foreach (OrderStatus::cases() as $status) {
            $html = view('livewire.frontend.user.order.partials.status-badge', [
                'order' => new Order(['status' => $status->value]),
            ])->render();

            $this->assertStringContainsString($status->label(), $html);
            $this->assertStringContainsString('badge-'.$status->color(), $html);
        }
    }

    public function test_views_do_not_use_hardcoded_status_numbers(): void
    {
        $offenders = [];

        foreach (File::allFiles(resource_path('views')) as $file) {
            $code = File::get($file->getPathname());

            if (preg_match('/\$(order|ro)->status\s*(==|===|!=|<|>|<=|>=)\s*\d/', $code)
                || preg_match('/\$statusMap\[\$order->status\]|\$stMap\[\$order->status\]/', $code)) {
                $offenders[] = $file->getRelativePathname();
            }
        }

        $this->assertSame([], $offenders, 'Use the OrderStatus enum (->value, ->label(), ->color()) instead of numbers.');
    }
}
