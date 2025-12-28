<?php


namespace Google\Service\Digitalassetlinks;

class CheckResponse extends \Google\Collection
{
  protected $collection_key = 'relationExtensions';
  
  public $debugString;
  
  public $errorCode;
  
  public $linked;
  
  public $maxAge;
  
  public $relationExtensions;

  
  public function setDebugString($debugString)
  {
    $this->debugString = $debugString;
  }
  
  public function getDebugString()
  {
    return $this->debugString;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setLinked($linked)
  {
    $this->linked = $linked;
  }
  
  public function getLinked()
  {
    return $this->linked;
  }
  
  public function setMaxAge($maxAge)
  {
    $this->maxAge = $maxAge;
  }
  
  public function getMaxAge()
  {
    return $this->maxAge;
  }
  
  public function setRelationExtensions($relationExtensions)
  {
    $this->relationExtensions = $relationExtensions;
  }
  
  public function getRelationExtensions()
  {
    return $this->relationExtensions;
  }
}


class_alias(CheckResponse::class, 'Google_Service_Digitalassetlinks_CheckResponse');
