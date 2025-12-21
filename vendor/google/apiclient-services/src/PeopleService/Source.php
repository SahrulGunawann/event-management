<?php


namespace Google\Service\PeopleService;

class Source extends \Google\Model
{
  
  public const TYPE_SOURCE_TYPE_UNSPECIFIED = 'SOURCE_TYPE_UNSPECIFIED';
  
  public const TYPE_ACCOUNT = 'ACCOUNT';
  
  public const TYPE_PROFILE = 'PROFILE';
  
  public const TYPE_DOMAIN_PROFILE = 'DOMAIN_PROFILE';
  
  public const TYPE_CONTACT = 'CONTACT';
  
  public const TYPE_OTHER_CONTACT = 'OTHER_CONTACT';
  
  public const TYPE_DOMAIN_CONTACT = 'DOMAIN_CONTACT';
  
  public $etag;
  
  public $id;
  protected $profileMetadataType = ProfileMetadata::class;
  protected $profileMetadataDataType = '';
  
  public $type;
  
  public $updateTime;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setProfileMetadata(ProfileMetadata $profileMetadata)
  {
    $this->profileMetadata = $profileMetadata;
  }
  
  public function getProfileMetadata()
  {
    return $this->profileMetadata;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Source::class, 'Google_Service_PeopleService_Source');
