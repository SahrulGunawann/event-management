<?php


namespace Google\Service\CloudSearch;

class InteractionData extends \Google\Model
{
  protected $urlType = SafeUrlProto::class;
  protected $urlDataType = '';

  
  public function setUrl(SafeUrlProto $url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(InteractionData::class, 'Google_Service_CloudSearch_InteractionData');
