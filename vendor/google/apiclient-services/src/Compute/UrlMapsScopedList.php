<?php


namespace Google\Service\Compute;

class UrlMapsScopedList extends \Google\Collection
{
  protected $collection_key = 'urlMaps';
  protected $urlMapsType = UrlMap::class;
  protected $urlMapsDataType = 'array';
  protected $warningType = UrlMapsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setUrlMaps($urlMaps)
  {
    $this->urlMaps = $urlMaps;
  }
  
  public function getUrlMaps()
  {
    return $this->urlMaps;
  }
  
  public function setWarning(UrlMapsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(UrlMapsScopedList::class, 'Google_Service_Compute_UrlMapsScopedList');
