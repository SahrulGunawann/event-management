<?php


namespace Google\Service\YouTube;

class ThumbnailDetails extends \Google\Model
{
  protected $defaultType = Thumbnail::class;
  protected $defaultDataType = '';
  protected $highType = Thumbnail::class;
  protected $highDataType = '';
  protected $maxresType = Thumbnail::class;
  protected $maxresDataType = '';
  protected $mediumType = Thumbnail::class;
  protected $mediumDataType = '';
  protected $standardType = Thumbnail::class;
  protected $standardDataType = '';

  
  public function setDefault(Thumbnail $default)
  {
    $this->default = $default;
  }
  
  public function getDefault()
  {
    return $this->default;
  }
  
  public function setHigh(Thumbnail $high)
  {
    $this->high = $high;
  }
  
  public function getHigh()
  {
    return $this->high;
  }
  
  public function setMaxres(Thumbnail $maxres)
  {
    $this->maxres = $maxres;
  }
  
  public function getMaxres()
  {
    return $this->maxres;
  }
  
  public function setMedium(Thumbnail $medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setStandard(Thumbnail $standard)
  {
    $this->standard = $standard;
  }
  
  public function getStandard()
  {
    return $this->standard;
  }
}


class_alias(ThumbnailDetails::class, 'Google_Service_YouTube_ThumbnailDetails');
