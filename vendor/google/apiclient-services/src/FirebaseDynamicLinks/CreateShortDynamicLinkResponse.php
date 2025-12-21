<?php


namespace Google\Service\FirebaseDynamicLinks;

class CreateShortDynamicLinkResponse extends \Google\Collection
{
  protected $collection_key = 'warning';
  
  public $previewLink;
  
  public $shortLink;
  protected $warningType = DynamicLinkWarning::class;
  protected $warningDataType = 'array';

  
  public function setPreviewLink($previewLink)
  {
    $this->previewLink = $previewLink;
  }
  
  public function getPreviewLink()
  {
    return $this->previewLink;
  }
  
  public function setShortLink($shortLink)
  {
    $this->shortLink = $shortLink;
  }
  
  public function getShortLink()
  {
    return $this->shortLink;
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


class_alias(CreateShortDynamicLinkResponse::class, 'Google_Service_FirebaseDynamicLinks_CreateShortDynamicLinkResponse');
