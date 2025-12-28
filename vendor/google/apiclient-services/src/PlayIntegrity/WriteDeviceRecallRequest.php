<?php


namespace Google\Service\PlayIntegrity;

class WriteDeviceRecallRequest extends \Google\Model
{
  
  public $integrityToken;
  protected $newValuesType = Values::class;
  protected $newValuesDataType = '';

  
  public function setIntegrityToken($integrityToken)
  {
    $this->integrityToken = $integrityToken;
  }
  
  public function getIntegrityToken()
  {
    return $this->integrityToken;
  }
  
  public function setNewValues(Values $newValues)
  {
    $this->newValues = $newValues;
  }
  
  public function getNewValues()
  {
    return $this->newValues;
  }
}


class_alias(WriteDeviceRecallRequest::class, 'Google_Service_PlayIntegrity_WriteDeviceRecallRequest');
