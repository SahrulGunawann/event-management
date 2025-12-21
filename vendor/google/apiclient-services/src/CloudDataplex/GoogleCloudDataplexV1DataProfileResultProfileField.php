<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataProfileResultProfileField extends \Google\Model
{
  
  public $mode;
  
  public $name;
  protected $profileType = GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfo::class;
  protected $profileDataType = '';
  
  public $type;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProfile(GoogleCloudDataplexV1DataProfileResultProfileFieldProfileInfo $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1DataProfileResultProfileField::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataProfileResultProfileField');
