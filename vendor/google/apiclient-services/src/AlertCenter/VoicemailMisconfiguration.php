<?php


namespace Google\Service\AlertCenter;

class VoicemailMisconfiguration extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $errorsType = VoicemailRecipientError::class;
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


class_alias(VoicemailMisconfiguration::class, 'Google_Service_AlertCenter_VoicemailMisconfiguration');
