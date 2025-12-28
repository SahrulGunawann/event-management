<?php


namespace Google\Service\CloudBuild;

class FailureInfo extends \Google\Model
{
  
  public $detail;
  
  public $type;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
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


class_alias(FailureInfo::class, 'Google_Service_CloudBuild_FailureInfo');
