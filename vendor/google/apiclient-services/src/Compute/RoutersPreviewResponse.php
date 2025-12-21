<?php


namespace Google\Service\Compute;

class RoutersPreviewResponse extends \Google\Model
{
  protected $resourceType = Router::class;
  protected $resourceDataType = '';

  
  public function setResource(Router $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(RoutersPreviewResponse::class, 'Google_Service_Compute_RoutersPreviewResponse');
