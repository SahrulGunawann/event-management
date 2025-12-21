<?php


namespace Google\Service\HangoutsChat;

class Attachment extends \Google\Model
{
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_DRIVE_FILE = 'DRIVE_FILE';
  
  public const SOURCE_UPLOADED_CONTENT = 'UPLOADED_CONTENT';
  protected $attachmentDataRefType = AttachmentDataRef::class;
  protected $attachmentDataRefDataType = '';
  
  public $contentName;
  
  public $contentType;
  
  public $downloadUri;
  protected $driveDataRefType = DriveDataRef::class;
  protected $driveDataRefDataType = '';
  
  public $name;
  
  public $source;
  
  public $thumbnailUri;

  
  public function setAttachmentDataRef(AttachmentDataRef $attachmentDataRef)
  {
    $this->attachmentDataRef = $attachmentDataRef;
  }
  
  public function getAttachmentDataRef()
  {
    return $this->attachmentDataRef;
  }
  
  public function setContentName($contentName)
  {
    $this->contentName = $contentName;
  }
  
  public function getContentName()
  {
    return $this->contentName;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setDownloadUri($downloadUri)
  {
    $this->downloadUri = $downloadUri;
  }
  
  public function getDownloadUri()
  {
    return $this->downloadUri;
  }
  
  public function setDriveDataRef(DriveDataRef $driveDataRef)
  {
    $this->driveDataRef = $driveDataRef;
  }
  
  public function getDriveDataRef()
  {
    return $this->driveDataRef;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setThumbnailUri($thumbnailUri)
  {
    $this->thumbnailUri = $thumbnailUri;
  }
  
  public function getThumbnailUri()
  {
    return $this->thumbnailUri;
  }
}


class_alias(Attachment::class, 'Google_Service_HangoutsChat_Attachment');
