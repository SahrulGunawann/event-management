<?php


namespace Google\Service\CloudProfiler;

class CreateProfileRequest extends \Google\Collection
{
  protected $collection_key = 'profileType';
  protected $deploymentType = Deployment::class;
  protected $deploymentDataType = '';
  
  public $profileType;

  
  public function setDeployment(Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setProfileType($profileType)
  {
    $this->profileType = $profileType;
  }
  
  public function getProfileType()
  {
    return $this->profileType;
  }
}


class_alias(CreateProfileRequest::class, 'Google_Service_CloudProfiler_CreateProfileRequest');
