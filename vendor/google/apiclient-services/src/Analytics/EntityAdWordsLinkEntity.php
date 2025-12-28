<?php


namespace Google\Service\Analytics;

class EntityAdWordsLinkEntity extends \Google\Model
{
  protected $webPropertyRefType = WebPropertyRef::class;
  protected $webPropertyRefDataType = '';

  
  public function setWebPropertyRef(WebPropertyRef $webPropertyRef)
  {
    $this->webPropertyRef = $webPropertyRef;
  }
  
  public function getWebPropertyRef()
  {
    return $this->webPropertyRef;
  }
}


class_alias(EntityAdWordsLinkEntity::class, 'Google_Service_Analytics_EntityAdWordsLinkEntity');
