<?php


namespace Google\Service\Compute;

class WireGroupEndpoint extends \Google\Model
{
  protected $interconnectsType = WireGroupEndpointInterconnect::class;
  protected $interconnectsDataType = 'map';

  
  public function setInterconnects($interconnects)
  {
    $this->interconnects = $interconnects;
  }
  
  public function getInterconnects()
  {
    return $this->interconnects;
  }
}


class_alias(WireGroupEndpoint::class, 'Google_Service_Compute_WireGroupEndpoint');
