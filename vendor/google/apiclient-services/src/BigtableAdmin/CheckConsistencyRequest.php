<?php


namespace Google\Service\BigtableAdmin;

class CheckConsistencyRequest extends \Google\Model
{
  
  public $consistencyToken;
  protected $dataBoostReadLocalWritesType = DataBoostReadLocalWrites::class;
  protected $dataBoostReadLocalWritesDataType = '';
  protected $standardReadRemoteWritesType = StandardReadRemoteWrites::class;
  protected $standardReadRemoteWritesDataType = '';

  
  public function setConsistencyToken($consistencyToken)
  {
    $this->consistencyToken = $consistencyToken;
  }
  
  public function getConsistencyToken()
  {
    return $this->consistencyToken;
  }
  
  public function setDataBoostReadLocalWrites(DataBoostReadLocalWrites $dataBoostReadLocalWrites)
  {
    $this->dataBoostReadLocalWrites = $dataBoostReadLocalWrites;
  }
  
  public function getDataBoostReadLocalWrites()
  {
    return $this->dataBoostReadLocalWrites;
  }
  
  public function setStandardReadRemoteWrites(StandardReadRemoteWrites $standardReadRemoteWrites)
  {
    $this->standardReadRemoteWrites = $standardReadRemoteWrites;
  }
  
  public function getStandardReadRemoteWrites()
  {
    return $this->standardReadRemoteWrites;
  }
}


class_alias(CheckConsistencyRequest::class, 'Google_Service_BigtableAdmin_CheckConsistencyRequest');
