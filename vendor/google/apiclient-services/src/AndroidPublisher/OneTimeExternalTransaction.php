<?php


namespace Google\Service\AndroidPublisher;

class OneTimeExternalTransaction extends \Google\Model
{
  
  public $externalTransactionToken;

  
  public function setExternalTransactionToken($externalTransactionToken)
  {
    $this->externalTransactionToken = $externalTransactionToken;
  }
  
  public function getExternalTransactionToken()
  {
    return $this->externalTransactionToken;
  }
}


class_alias(OneTimeExternalTransaction::class, 'Google_Service_AndroidPublisher_OneTimeExternalTransaction');
