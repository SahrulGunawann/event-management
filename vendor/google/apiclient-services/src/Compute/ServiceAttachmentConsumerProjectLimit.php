<?php


namespace Google\Service\Compute;

class ServiceAttachmentConsumerProjectLimit extends \Google\Model
{
  
  public $connectionLimit;
  
  public $networkUrl;
  
  public $projectIdOrNum;

  
  public function setConnectionLimit($connectionLimit)
  {
    $this->connectionLimit = $connectionLimit;
  }
  
  public function getConnectionLimit()
  {
    return $this->connectionLimit;
  }
  
  public function setNetworkUrl($networkUrl)
  {
    $this->networkUrl = $networkUrl;
  }
  
  public function getNetworkUrl()
  {
    return $this->networkUrl;
  }
  
  public function setProjectIdOrNum($projectIdOrNum)
  {
    $this->projectIdOrNum = $projectIdOrNum;
  }
  
  public function getProjectIdOrNum()
  {
    return $this->projectIdOrNum;
  }
}


class_alias(ServiceAttachmentConsumerProjectLimit::class, 'Google_Service_Compute_ServiceAttachmentConsumerProjectLimit');
