import { router } from "@inertiajs/react"
import { useState } from "react"
import { route } from "ziggy-js"

export default function SubscriptionUpgrade() {
    const monthlyPrice = Number(import.meta.env.VITE_STRIPE_PRICE_VIEW_MONTHLY ?? 5000);
    const yearlyPrice = Number(import.meta.env.VITE_STRIPE_PRICE_VIEW_YEARLY ?? 48000);

    const yearlyAtMonthlyRate = monthlyPrice * 12;
    const annualSavings = yearlyAtMonthlyRate - yearlyPrice;

    const format = (amount: number) => amount.toLocaleString('es-CL');

    const [loading, setLoading] = useState(false)

    const swapPlan = (newPlan: string) => {
        setLoading(true)
        router.post(
            route('subscription.swap', newPlan),
            {},
            {
                onFinish: () => {
                    setLoading(false)
                },
                preserveScroll: true
            }
        )
    }

    return (
        <div className="rounded-xl bg-purple-950 p-6 mb-6">
            <div className="flex items-start gap-4">
                <div className="flex-1">
                    <h3 className="text-2xl font-bold mb-1 text-white">
                        Upgrade a Anual y ahorra
                    </h3>
                    <p className="text-white mb-4">
                        Paga ${format(yearlyPrice)} al año en lugar de ${format(yearlyAtMonthlyRate)} (${format(monthlyPrice)} × 12).
                        <strong> Te ahorras ${format(annualSavings)} al año</strong> — el equivalente a 2 meses gratis.
                    </p>
                    <button onClick={() => swapPlan('yearly')}
                        className="bg-amber-500 hover:bg-amber-400 text-white font-bold py-3 px-6 rounded-lg disabled:opacity-50 cursor-pointer"
                    >
                        {loading ? 'Procesando...' : 'Upgrade a Anual'}
                    </button>
                    <p className="text-xs text-fuchsia-300 mt-4 text-center">
                        Solo pagas la diferencia proporcional al tiempo que te queda del mes actual.
                    </p>

                    <p className="text-xs text-fuchsia-300 mt-1 text-center">
                        El pago se realizará a tu tarjeta de crédito o debito utilizada
                    </p>
                </div>
            </div>
        </div>
    );
}
