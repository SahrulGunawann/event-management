<?php


namespace Google\Service\Compute;

class DisksResizeRequest extends \Google\Model
{
  
  public $sizeGb;

  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
}


class_alias(DisksResizeRequest::class, 'Google_Service_Compute_DisksResizeRequest');
