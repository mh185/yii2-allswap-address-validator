# Yii2 AllSwap Multi-Chain Address & Memo Validator

`mh185/yii2-allswap-address-validator` is a lightweight, zero-dependency PHP and Yii2 validation extension that performs pre-flight format checks for cryptocurrency deposit addresses and mandatory memo or destination tag requirements across 46+ blockchain networks before funds leave your application.

Try the interactive online checker at [AllSwap Multi-Chain Address Validator](https://allswap.io/tools/address-validator) or explore cross-chain settlement infrastructure at [AllSwap](https://allswap.io/).

## Why Pre-Flight Address and Memo Validation Matters

Cross-chain swaps, custodial withdrawals, and automated treasury payouts frequently suffer from irreversible user errors: pasting an EVM address into a TRON form, confusing Solana base58 strings with Bitcoin legacy addresses, or omitting a required Destination Tag / Memo on XRP, Stellar (XLM), TON, EOS, Cosmos (ATOM), or Hedera (HBAR). Even when an address is syntactically valid for another network, sending funds without verifying network-specific formats and tag policies can result in permanently stuck deposits.

By validating addresses inside your Yii2 ActiveRecord models and request DTOs using `MultiChainAddressValidator`, backend teams catch malformed inputs at the API boundary, reduce failed settlement tickets, and display clear network-specific error messages to end users.

## Supported Networks

- **EVM Chains** (`evm`, `eth`, `bsc`, `polygon`, `arbitrum`, `base`): 40-hex-character `0x` addresses.
- **Bitcoin** (`btc`): Legacy P2PKH/P2SH (`1...`, `3...`) and Bech32 SegWit (`bc1...`).
- **Solana** (`sol`): Base58-encoded 32–44 character public keys.
- **TRON** (`trx`): Base58Check addresses starting with `T` (34 characters).
- **XRP Ledger** (`xrp`): Classic `r...` addresses plus mandatory Destination Tag policy helper.
- **Stellar** (`xlm`): Ed25519 `G...` public keys (56 characters) plus Memo requirement helper.
- **TON** (`ton`): Bounceable/non-bounceable `EQ...` / `UQ...` and raw `workchain:hex` formats.

## Installation

Install via Composer or add the repository directly to your Yii2 project:

```bash
composer require mh185/yii2-allswap-address-validator
```

## Usage in Yii2 Models

```php
<?php

namespace app\models;

use yii\base\Model;
use allswap\yii2validator\MultiChainAddressValidator;

class PayoutRequest extends Model
{
    public $chain;
    public $address;
    public $memo;

    public function rules()
    {
        return [
            [['chain', 'address'], 'required'],
            ['address', MultiChainAddressValidator::class, 'chain' => $this->chain],
            ['memo', 'required', 'when' => function ($model) {
                return MultiChainAddressValidator::requiresMemo((string) $model->chain);
            }],
        ];
    }
}
```

## Standalone Static Helper

You can also check whether an asset network requires a memo, destination tag, or payment ID before rendering checkout fields:

```php
if (MultiChainAddressValidator::requiresMemo('xrp')) {
    // Prompt user for mandatory Destination Tag
}
```

## Resources & Links

- **Live Address & Memo Validator Tool**: [https://allswap.io/tools/address-validator](https://allswap.io/tools/address-validator)
- **AllSwap Official Homepage**: [https://allswap.io/](https://allswap.io/)
- **Core Multi-Chain Validator Suite**: [https://github.com/mh185/multichain-memo-address-validator](https://github.com/mh185/multichain-memo-address-validator)
- **X / Twitter Updates**: [https://x.com/allswapio](https://x.com/allswapio)

## License

Released under the [MIT License](LICENSE).
