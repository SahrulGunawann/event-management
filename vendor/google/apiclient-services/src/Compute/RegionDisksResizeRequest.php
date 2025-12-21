<?php


namespace Google\Service\Compute;

class RegionDisksResizeRequest extends \Google\Model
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


class_alias(RegionDisksResizeRequest::class, 'Google_Service_Compute_RegionDisksResizeRequest');
