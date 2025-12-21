<?php


namespace Google\Service\CloudDeploy;

class Standard extends \Google\Model
{
  protected $postdeployType = Postdeploy::class;
  protected $postdeployDataType = '';
  protected $predeployType = Predeploy::class;
  protected $predeployDataType = '';
  
  public $verify;

  
  public function setPostdeploy(Postdeploy $postdeploy)
  {
    $this->postdeploy = $postdeploy;
  }
  
  public function getPostdeploy()
  {
    return $this->postdeploy;
  }
  
  public function setPredeploy(Predeploy $predeploy)
  {
    $this->predeploy = $predeploy;
  }
  
  public function getPredeploy()
  {
    return $this->predeploy;
  }
  
  public function setVerify($verify)
  {
    $this->verify = $verify;
  }
  
  public function getVerify()
  {
    return $this->verify;
  }
}


class_alias(Standard::class, 'Google_Service_CloudDeploy_Standard');
