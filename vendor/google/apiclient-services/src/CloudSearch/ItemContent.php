<?php


namespace Google\Service\CloudSearch;

class ItemContent extends \Google\Model
{
  
  public const CONTENT_FORMAT_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CONTENT_FORMAT_HTML = 'HTML';
  
  public const CONTENT_FORMAT_TEXT = 'TEXT';
  
  public const CONTENT_FORMAT_RAW = 'RAW';
  protected $contentDataRefType = UploadItemRef::class;
  protected $contentDataRefDataType = '';
  
  public $contentFormat;
  
  public $hash;
  
  public $inlineContent;

  
  public function setContentDataRef(UploadItemRef $contentDataRef)
  {
    $this->contentDataRef = $contentDataRef;
  }
  
  public function getContentDataRef()
  {
    return $this->contentDataRef;
  }
  
  public function setContentFormat($contentFormat)
  {
    $this->contentFormat = $contentFormat;
  }
  
  public function getContentFormat()
  {
    return $this->contentFormat;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setInlineContent($inlineContent)
  {
    $this->inlineContent = $inlineContent;
  }
  
  public function getInlineContent()
  {
    return $this->inlineContent;
  }
}


class_alias(ItemContent::class, 'Google_Service_CloudSearch_ItemContent');
