<?php


namespace Google\Service\CloudSearch;

class DriveMimeTypeRestrict extends \Google\Model
{
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  public const TYPE_PDF = 'PDF';
  public const TYPE_DOCUMENT = 'DOCUMENT';
  public const TYPE_PRESENTATION = 'PRESENTATION';
  public const TYPE_SPREADSHEET = 'SPREADSHEET';
  public const TYPE_FORM = 'FORM';
  public const TYPE_DRAWING = 'DRAWING';
  public const TYPE_SCRIPT = 'SCRIPT';
  public const TYPE_MAP = 'MAP';
  public const TYPE_IMAGE = 'IMAGE';
  public const TYPE_AUDIO = 'AUDIO';
  public const TYPE_VIDEO = 'VIDEO';
  public const TYPE_FOLDER = 'FOLDER';
  public const TYPE_ARCHIVE = 'ARCHIVE';
  public const TYPE_SITE = 'SITE';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(DriveMimeTypeRestrict::class, 'Google_Service_CloudSearch_DriveMimeTypeRestrict');
