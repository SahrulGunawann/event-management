<?php


namespace Google\Service\Translate;

class DocumentInputConfig extends \Google\Model
{
  
  public $content;
  protected $gcsSourceType = GcsSource::class;
  protected $gcsSourceDataType = '';
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setGcsSource(GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(DocumentInputConfig::class, 'Google_Service_Translate_DocumentInputConfig');
