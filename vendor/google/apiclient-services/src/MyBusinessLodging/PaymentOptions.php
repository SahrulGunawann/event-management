<?php


namespace Google\Service\MyBusinessLodging;

class PaymentOptions extends \Google\Model
{
  
  public const CASH_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CASH_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CASH_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CASH_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CHEQUE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CHEQUE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CHEQUE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CHEQUE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CREDIT_CARD_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CREDIT_CARD_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CREDIT_CARD_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CREDIT_CARD_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const DEBIT_CARD_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const DEBIT_CARD_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const DEBIT_CARD_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const DEBIT_CARD_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MOBILE_NFC_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MOBILE_NFC_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MOBILE_NFC_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MOBILE_NFC_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $cash;
  
  public $cashException;
  
  public $cheque;
  
  public $chequeException;
  
  public $creditCard;
  
  public $creditCardException;
  
  public $debitCard;
  
  public $debitCardException;
  
  public $mobileNfc;
  
  public $mobileNfcException;

  
  public function setCash($cash)
  {
    $this->cash = $cash;
  }
  
  public function getCash()
  {
    return $this->cash;
  }
  
  public function setCashException($cashException)
  {
    $this->cashException = $cashException;
  }
  
  public function getCashException()
  {
    return $this->cashException;
  }
  
  public function setCheque($cheque)
  {
    $this->cheque = $cheque;
  }
  
  public function getCheque()
  {
    return $this->cheque;
  }
  
  public function setChequeException($chequeException)
  {
    $this->chequeException = $chequeException;
  }
  
  public function getChequeException()
  {
    return $this->chequeException;
  }
  
  public function setCreditCard($creditCard)
  {
    $this->creditCard = $creditCard;
  }
  
  public function getCreditCard()
  {
    return $this->creditCard;
  }
  
  public function setCreditCardException($creditCardException)
  {
    $this->creditCardException = $creditCardException;
  }
  
  public function getCreditCardException()
  {
    return $this->creditCardException;
  }
  
  public function setDebitCard($debitCard)
  {
    $this->debitCard = $debitCard;
  }
  
  public function getDebitCard()
  {
    return $this->debitCard;
  }
  
  public function setDebitCardException($debitCardException)
  {
    $this->debitCardException = $debitCardException;
  }
  
  public function getDebitCardException()
  {
    return $this->debitCardException;
  }
  
  public function setMobileNfc($mobileNfc)
  {
    $this->mobileNfc = $mobileNfc;
  }
  
  public function getMobileNfc()
  {
    return $this->mobileNfc;
  }
  
  public function setMobileNfcException($mobileNfcException)
  {
    $this->mobileNfcException = $mobileNfcException;
  }
  
  public function getMobileNfcException()
  {
    return $this->mobileNfcException;
  }
}


class_alias(PaymentOptions::class, 'Google_Service_MyBusinessLodging_PaymentOptions');
