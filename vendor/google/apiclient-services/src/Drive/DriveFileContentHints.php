<?php


namespace Google\Service\Drive;

class DriveFileContentHints extends \Google\Model
{
  
  public $indexableText;
  protected $thumbnailType = DriveFileContentHintsThumbnail::class;
  protected $thumbnailDataType = '';

  
  public function setIndexableText($indexableText)
  {
    $this->indexableText = $indexableText;
  }
  
  public function getIndexableText()
  {
    return $this->indexableText;
  }
  
  public function setThumbnail(DriveFileContentHintsThumbnail $thumbnail)
  {
    $this->thumbnail = $thumbnail;
  }
  
  public function getThumbnail()
  {
    return $this->thumbnail;
  }
}


class_alias(DriveFileContentHints::class, 'Google_Service_Drive_DriveFileContentHints');
