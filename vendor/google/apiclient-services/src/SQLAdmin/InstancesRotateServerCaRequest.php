<?php


namespace Google\Service\SQLAdmin;

class InstancesRotateServerCaRequest extends \Google\Model
{
  protected $rotateServerCaContextType = RotateServerCaContext::class;
  protected $rotateServerCaContextDataType = '';

  
  public function setRotateServerCaContext(RotateServerCaContext $rotateServerCaContext)
  {
    $this->rotateServerCaContext = $rotateServerCaContext;
  }
  
  public function getRotateServerCaContext()
  {
    return $this->rotateServerCaContext;
  }
}


class_alias(InstancesRotateServerCaRequest::class, 'Google_Service_SQLAdmin_InstancesRotateServerCaRequest');
