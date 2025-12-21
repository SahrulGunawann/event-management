<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ByteContentItem extends \Google\Model
{
  
  public const TYPE_BYTES_TYPE_UNSPECIFIED = 'BYTES_TYPE_UNSPECIFIED';
  
  public const TYPE_IMAGE = 'IMAGE';
  
  public const TYPE_IMAGE_JPEG = 'IMAGE_JPEG';
  
  public const TYPE_IMAGE_BMP = 'IMAGE_BMP';
  
  public const TYPE_IMAGE_PNG = 'IMAGE_PNG';
  
  public const TYPE_IMAGE_SVG = 'IMAGE_SVG';
  
  public const TYPE_TEXT_UTF8 = 'TEXT_UTF8';
  
  public const TYPE_WORD_DOCUMENT = 'WORD_DOCUMENT';
  
  public const TYPE_PDF = 'PDF';
  
  public const TYPE_POWERPOINT_DOCUMENT = 'POWERPOINT_DOCUMENT';
  
  public const TYPE_EXCEL_DOCUMENT = 'EXCEL_DOCUMENT';
  
  public const TYPE_AVRO = 'AVRO';
  
  public const TYPE_CSV = 'CSV';
  
  public const TYPE_TSV = 'TSV';
  
  public const TYPE_AUDIO = 'AUDIO';
  
  public const TYPE_VIDEO = 'VIDEO';
  
  public const TYPE_EXECUTABLE = 'EXECUTABLE';
  
  public const TYPE_AI_MODEL = 'AI_MODEL';
  
  public $data;
  
  public $type;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GooglePrivacyDlpV2ByteContentItem::class, 'Google_Service_DLP_GooglePrivacyDlpV2ByteContentItem');
