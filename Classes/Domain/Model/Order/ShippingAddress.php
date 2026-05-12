<?php

namespace Extcode\Cart\Domain\Model\Order;

/*
 * This file is part of the package extcode/cart.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

class ShippingAddress extends AbstractAddress
{
    /**
     * @var string
     */
    protected $dhlCustomerNumber = '';

    /**
     * @var string
     */
    protected $packstationNumber = '';

    /**
     * @return string
     */
    public function getDhlCustomerNumber(): string
    {
        return $this->dhlCustomerNumber;
    }

    /**
     * @param string $dhlCustomerNumber
     */
    public function setDhlCustomerNumber(string $dhlCustomerNumber)
    {
        $this->dhlCustomerNumber = $dhlCustomerNumber;
    }

    /**
     * @return string
     */
    public function getPackstationNumber(): string
    {
        return $this->packstationNumber;
    }

    /**
     * @param string $packstationNumber
     */
    public function setPackstationNumber(string $packstationNumber)
    {
        $this->packstationNumber = $packstationNumber;
    }
}
