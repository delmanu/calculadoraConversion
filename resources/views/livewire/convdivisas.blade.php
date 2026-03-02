<div>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Bebas+Neue&family=IBM+Plex+Mono:wght@400;600&display=swap');

        .converter-wrapper {
            min-height: 100vh;
            background: #0a0a0a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'IBM Plex Mono', monospace;
        }

        .converter-card {
            background: #111;
            border: 1px solid #2a2a2a;
            padding: 3rem;
            width: 100%;
            max-width: 480px;
            position: relative;
            overflow: hidden;
        }

        .converter-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #00ff87, #00c9ff);
        }

        .converter-card::after {
            content: 'MXN → USD';
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.2em;
            color: #333;
        }

        .converter-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3rem;
            letter-spacing: 0.05em;
            color: #fff;
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .converter-subtitle {
            font-size: 0.7rem;
            color: #555;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-bottom: 2.5rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-label {
            display: block;
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 0.75rem;
        }

        .input-row {
            display: flex;
            gap: 0;
        }

        .currency-prefix {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-right: none;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            color: #00ff87;
            letter-spacing: 0.1em;
        }

        .converter-input {
            flex: 1;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            color: #fff;
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.1rem;
            padding: 0.9rem 1rem;
            outline: none;
            transition: border-color 0.2s;
            -moz-appearance: textfield;
        }

        .converter-input::-webkit-outer-spin-button,
        .converter-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
        }

        .converter-input:focus {
            border-color: #00ff87;
        }

        .converter-input::placeholder {
            color: #333;
        }

        .convert-btn {
            width: 100%;
            background: #00ff87;
            color: #000;
            border: none;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            letter-spacing: 0.15em;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.15s;
            margin-bottom: 2rem;
        }

        .convert-btn:hover {
            background: #00c9ff;
            transform: translateY(-1px);
        }

        .convert-btn:active {
            transform: translateY(0);
        }

        .result-section {
            border-top: 1px solid #1e1e1e;
            padding-top: 1.5rem;
        }

        .result-label {
            font-size: 0.65rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 0.5rem;
        }

        .result-amount {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 3.5rem;
            letter-spacing: 0.02em;
            line-height: 1;
            background: linear-gradient(90deg, #00ff87, #00c9ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .result-currency {
            font-size: 0.7rem;
            color: #444;
            letter-spacing: 0.2em;
            margin-top: 0.4rem;
        }

        .divider-line {
            position: absolute;
            bottom: 0;
            left: 3rem;
            right: 3rem;
            height: 1px;
            background: linear-gradient(90deg, transparent, #1e1e1e, transparent);
        }
    </style>

    <div class="converter-wrapper">
        <div class="converter-card">

            <div class="converter-title">Convertidor</div>
            <div class="converter-subtitle">Tipo de cambio en tiempo real</div>

            <div class="input-group">
                <label class="input-label">Ingresa el monto en pesos</label>
                <div class="input-row">
                    <span class="currency-prefix">MXN</span>
                    <input
                        class="converter-input"
                        type="number"
                        wire:model.live="monedamxn"
                        placeholder="0.00"
                    >
                </div>
            </div>

            <button class="convert-btn" wire:click="convertir">
                ▶ Convertir
            </button>

            <div class="result-section">
                <div class="result-label">Total en dólares</div>
                <div class="result-amount">{{ $resultado ?? '—' }}</div>
                <div class="result-currency">USD · DÓLARES AMERICANOS</div>
            </div>

            <div class="divider-line"></div>
        </div>
    </div>
</div>
