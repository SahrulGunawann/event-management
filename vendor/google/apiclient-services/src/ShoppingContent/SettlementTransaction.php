<?php


namespace Google\Service\ShoppingContent;

class SettlementTransaction extends \Google\Model
{
  protected $amountType = SettlementTransactionAmount::class;
  protected $amountDataType = '';
  protected $identifiersType = SettlementTransactionIdentifiers::class;
  protected $identifiersDataType = '';
  
  public $kind;
  protected $transactionType = SettlementTransactionTransaction::class;
  protected $transactionDataType = '';

  
  public function setAmount(SettlementTransactionAmount $amount)
  {
    $this->amount = $amount;
  }
  
  public function getAmount()
  {
    return $this->amount;
  }
  
  public function setIdentifiers(SettlementTransactionIdentifiers $identifiers)
  {
    $this->identifiers = $identifiers;
  }
  
  public function getIdentifiers()
  {
    return $this->identifiers;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTransaction(SettlementTransactionTransaction $transaction)
  {
    $this->transaction = $transaction;
  }
  
  public function getTransaction()
  {
    return $this->transaction;
  }
}


class_alias(SettlementTransaction::class, 'Google_Service_ShoppingContent_SettlementTransaction');
