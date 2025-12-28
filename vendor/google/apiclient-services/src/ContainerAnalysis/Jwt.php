<?php


namespace Google\Service\ContainerAnalysis;

class Jwt extends \Google\Model
{
  
  public $compactJwt;

  
  public function setCompactJwt($compactJwt)
  {
    $this->compactJwt = $compactJwt;
  }
  
  public function getCompactJwt()
  {
    return $this->compactJwt;
  }
}


class_alias(Jwt::class, 'Google_Service_ContainerAnalysis_Jwt');
