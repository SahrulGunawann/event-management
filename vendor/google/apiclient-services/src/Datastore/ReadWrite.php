<?php


namespace Google\Service\Datastore;

class ReadWrite extends \Google\Model
{
  
  public $previousTransaction;

  
  public function setPreviousTransaction($previousTransaction)
  {
    $this->previousTransaction = $previousTransaction;
  }
  
  public function getPreviousTransaction()
  {
    return $this->previousTransaction;
  }
}


class_alias(ReadWrite::class, 'Google_Service_Datastore_ReadWrite');
