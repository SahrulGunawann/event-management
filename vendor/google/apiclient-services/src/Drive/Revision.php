<?php


namespace Google\Service\Drive;

class Revision extends \Google\Model
{
  
  public $exportLinks;
  
  public $id;
  
  public $keepForever;
  
  public $kind;
  protected $lastModifyingUserType = User::class;
  protected $lastModifyingUserDataType = '';
  
  public $md5Checksum;
  
  public $mimeType;
  
  public $modifiedTime;
  
  public $originalFilename;
  
  public $publishAuto;
  
  public $published;
  
  public $publishedLink;
  
  public $publishedOutsideDomain;
  
  public $size;

  
  public function setExportLinks($exportLinks)
  {
    $this->exportLinks = $exportLinks;
  }
  
  public function getExportLinks()
  {
    return $this->exportLinks;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKeepForever($keepForever)
  {
    $this->keepForever = $keepForever;
  }
  
  public function getKeepForever()
  {
    return $this->keepForever;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastModifyingUser(User $lastModifyingUser)
  {
    $this->lastModifyingUser = $lastModifyingUser;
  }
  
  public function getLastModifyingUser()
  {
    return $this->lastModifyingUser;
  }
  
  public function setMd5Checksum($md5Checksum)
  {
    $this->md5Checksum = $md5Checksum;
  }
  
  public function getMd5Checksum()
  {
    return $this->md5Checksum;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setModifiedTime($modifiedTime)
  {
    $this->modifiedTime = $modifiedTime;
  }
  
  public function getModifiedTime()
  {
    return $this->modifiedTime;
  }
  
  public function setOriginalFilename($originalFilename)
  {
    $this->originalFilename = $originalFilename;
  }
  
  public function getOriginalFilename()
  {
    return $this->originalFilename;
  }
  
  public function setPublishAuto($publishAuto)
  {
    $this->publishAuto = $publishAuto;
  }
  
  public function getPublishAuto()
  {
    return $this->publishAuto;
  }
  
  public function setPublished($published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setPublishedLink($publishedLink)
  {
    $this->publishedLink = $publishedLink;
  }
  
  public function getPublishedLink()
  {
    return $this->publishedLink;
  }
  
  public function setPublishedOutsideDomain($publishedOutsideDomain)
  {
    $this->publishedOutsideDomain = $publishedOutsideDomain;
  }
  
  public function getPublishedOutsideDomain()
  {
    return $this->publishedOutsideDomain;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(Revision::class, 'Google_Service_Drive_Revision');
