<?php


namespace Google\Service\FirebaseDynamicLinks;

class ManagedShortLink extends \Google\Collection
{
  
  public const VISIBILITY_UNSPECIFIED_VISIBILITY = 'UNSPECIFIED_VISIBILITY';
  
  public const VISIBILITY_UNARCHIVED = 'UNARCHIVED';
  
  public const VISIBILITY_ARCHIVED = 'ARCHIVED';
  
  public const VISIBILITY_NEVER_SHOWN = 'NEVER_SHOWN';
  protected $collection_key = 'flaggedAttribute';
  
  public $creationTime;
  
  public $flaggedAttribute;
  protected $infoType = DynamicLinkInfo::class;
  protected $infoDataType = '';
  
  public $link;
  
  public $linkName;
  
  public $visibility;

  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setFlaggedAttribute($flaggedAttribute)
  {
    $this->flaggedAttribute = $flaggedAttribute;
  }
  
  public function getFlaggedAttribute()
  {
    return $this->flaggedAttribute;
  }
  
  public function setInfo(DynamicLinkInfo $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setLink($link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setLinkName($linkName)
  {
    $this->linkName = $linkName;
  }
  
  public function getLinkName()
  {
    return $this->linkName;
  }
  
  public function setVisibility($visibility)
  {
    $this->visibility = $visibility;
  }
  
  public function getVisibility()
  {
    return $this->visibility;
  }
}


class_alias(ManagedShortLink::class, 'Google_Service_FirebaseDynamicLinks_ManagedShortLink');
