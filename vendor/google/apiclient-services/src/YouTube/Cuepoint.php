<?php


namespace Google\Service\YouTube;

class Cuepoint extends \Google\Model
{
  public const CUE_TYPE_cueTypeUnspecified = 'cueTypeUnspecified';
  public const CUE_TYPE_cueTypeAd = 'cueTypeAd';
  
  public $cueType;
  
  public $durationSecs;
  
  public $etag;
  
  public $id;
  
  public $insertionOffsetTimeMs;
  
  public $walltimeMs;

  
  public function setCueType($cueType)
  {
    $this->cueType = $cueType;
  }
  
  public function getCueType()
  {
    return $this->cueType;
  }
  
  public function setDurationSecs($durationSecs)
  {
    $this->durationSecs = $durationSecs;
  }
  
  public function getDurationSecs()
  {
    return $this->durationSecs;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInsertionOffsetTimeMs($insertionOffsetTimeMs)
  {
    $this->insertionOffsetTimeMs = $insertionOffsetTimeMs;
  }
  
  public function getInsertionOffsetTimeMs()
  {
    return $this->insertionOffsetTimeMs;
  }
  
  public function setWalltimeMs($walltimeMs)
  {
    $this->walltimeMs = $walltimeMs;
  }
  
  public function getWalltimeMs()
  {
    return $this->walltimeMs;
  }
}


class_alias(Cuepoint::class, 'Google_Service_YouTube_Cuepoint');
