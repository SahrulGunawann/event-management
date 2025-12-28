<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3SummaryOptions extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_PARAGRAPH = 'PARAGRAPH';
  
  public const FORMAT_BULLETS = 'BULLETS';
  
  public const LENGTH_LENGTH_UNSPECIFIED = 'LENGTH_UNSPECIFIED';
  
  public const LENGTH_BRIEF = 'BRIEF';
  
  public const LENGTH_MODERATE = 'MODERATE';
  
  public const LENGTH_COMPREHENSIVE = 'COMPREHENSIVE';
  
  public $format;
  
  public $length;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3SummaryOptions::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3SummaryOptions');
