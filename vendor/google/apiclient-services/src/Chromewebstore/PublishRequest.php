<?php


namespace Google\Service\Chromewebstore;

class PublishRequest extends \Google\Model
{
  
  public $deployPercentage;
  
  public $reviewExemption;
  
  public $target;

  
  public function setDeployPercentage($deployPercentage)
  {
    $this->deployPercentage = $deployPercentage;
  }
  
  public function getDeployPercentage()
  {
    return $this->deployPercentage;
  }
  
  public function setReviewExemption($reviewExemption)
  {
    $this->reviewExemption = $reviewExemption;
  }
  
  public function getReviewExemption()
  {
    return $this->reviewExemption;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(PublishRequest::class, 'Google_Service_Chromewebstore_PublishRequest');
