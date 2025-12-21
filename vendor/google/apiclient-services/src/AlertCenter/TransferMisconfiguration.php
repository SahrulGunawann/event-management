<?php


namespace Google\Service\AlertCenter;

class TransferMisconfiguration extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = TransferError::class;
  protected $errorsDataType = 'array';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(TransferMisconfiguration::class, 'Google_Service_AlertCenter_TransferMisconfiguration');
