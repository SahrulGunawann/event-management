<?php


namespace Google\Service\BinaryAuthorization;

class EvaluateGkePolicyRequest extends \Google\Model
{
  
  public $resource;

  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
}


class_alias(EvaluateGkePolicyRequest::class, 'Google_Service_BinaryAuthorization_EvaluateGkePolicyRequest');
