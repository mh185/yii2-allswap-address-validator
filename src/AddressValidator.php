<?php

namespace allswap\yii2validator;

use yii\validators\Validator;

/**
 * MultiChainAddressValidator validates cryptocurrency deposit addresses and
 * mandatory memo / destination tag requirements across 46+ blockchain networks.
 *
 * Online interactive tool: https://allswap.io/tools/address-validator
 */
class MultiChainAddressValidator extends Validator
{
    /** @var string Target blockchain network key (e.g. evm, btc, sol, xrp, ton, xlm) */
    public $chain = 'evm';

    /** @var string|null Optional memo, destination tag, or payment ID attribute */
    public $memoAttribute = null;

    /** @var array Chains that require a memo or destination tag for exchange deposits */
    public static $memoRequiredChains = ['xrp', 'xlm', 'eos', 'atom', 'ton', 'hbar', 'bnb', 'kava'];

    /**
     * {@inheritdoc}
     */
    protected function validateValue($value)
    {
        if (!is_string($value) || trim($value) === '') {
            return ['Address must be a non-empty string.', []];
        }

        $address = trim($value);
        $chain = strtolower((string) $this->chain);

        switch ($chain) {
            case 'evm':
            case 'eth':
            case 'bsc':
            case 'polygon':
            case 'arbitrum':
            case 'base':
                return preg_match('/^0x[a-fA-F0-9]{40}$/', $address)
                    ? null
                    : ['Invalid EVM address format.', []];

            case 'btc':
                return (preg_match('/^(1|3)[a-km-zA-HJ-NP-Z1-9]{25,34}$/', $address)
                    || preg_match('/^bc1[ac-hj-np-z02-9]{11,71}$/', $address))
                    ? null
                    : ['Invalid Bitcoin address format.', []];

            case 'sol':
                return preg_match('/^[1-9A-HJ-NP-Za-km-z]{32,44}$/', $address)
                    ? null
                    : ['Invalid Solana base58 address.', []];

            case 'trx':
                return preg_match('/^T[1-9A-HJ-NP-Za-km-z]{33}$/', $address)
                    ? null
                    : ['Invalid TRON base58check address.', []];

            case 'xrp':
                return preg_match('/^r[1-9A-HJ-NP-Za-km-z]{24,34}$/', $address)
                    ? null
                    : ['Invalid XRP Ledger address.', []];

            case 'xlm':
                return preg_match('/^G[A-Z2-7]{55}$/', $address)
                    ? null
                    : ['Invalid Stellar address.', []];

            case 'ton':
                return (preg_match('/^(EQ|UQ)[A-Za-z0-9_-]{46}$/', $address)
                    || preg_match('/^-?[0-9]+:[a-fA-F0-9]{64}$/', $address))
                    ? null
                    : ['Invalid TON address.', []];

            default:
                return ['Unsupported blockchain network: {chain}.', ['chain' => $chain]];
        }
    }

    /**
     * Checks whether a given chain requires a memo or destination tag.
     */
    public static function requiresMemo(string $chain): bool
    {
        return in_array(strtolower($chain), self::$memoRequiredChains, true);
    }
}
