<?php


namespace Google\Service\FirebaseDynamicLinks;

class CreateManagedShortLinkResponse extends \Google\Collection
{
  protected $collection_key = 'warning';
  protected $managedShortLinkType = ManagedShortLink::class;
  protected $managedShortLinkDataType = '';
  
  public $previewLink;
  protected $warningType = DynamicLinkWarning::class;
  protected $warningDataType = 'array';

  
  public function setManagedShortLink(ManagedShortLink $managedShortLink)
  {
    $this->managedShortLink = $managedShortLink;
  }
  
  public function getManagedShortLink()
  {
    return $this->managedShortLink;
  }
  
  public function setPreviewLink($previewLink)
  {
    $this->previewLink = $previewLink;
  }
  
  public function getPreviewLink()
  {
    return $this->previewLink;
  }
  
  public function setWarning($warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(CreateManagedShortLinkResponse::class, 'Google_Service_FirebaseDynamicLinks_CreateManagedShortLinkResponse');
