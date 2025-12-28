<?php


namespace Google\Service\Firestore;

class BeginTransactionRequest extends \Google\Model
{
  protected $optionsType = TransactionOptions::class;
  protected $optionsDataType = '';

  
  public function setOptions(TransactionOptions $options)
  {
    $this->options = $options;
  }
  
  public function getOptions()
  {
    return $this->options;
  }
}


class_alias(BeginTransactionRequest::class, 'Google_Service_Firestore_BeginTransactionRequest');
