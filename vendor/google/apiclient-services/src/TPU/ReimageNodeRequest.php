<?php


namespace Google\Service\TPU;

class ReimageNodeRequest extends \Google\Model
{
  
  public $tensorflowVersion;

  
  public function setTensorflowVersion($tensorflowVersion)
  {
    $this->tensorflowVersion = $tensorflowVersion;
  }
  
  public function getTensorflowVersion()
  {
    return $this->tensorflowVersion;
  }
}


class_alias(ReimageNodeRequest::class, 'Google_Service_TPU_ReimageNodeRequest');
