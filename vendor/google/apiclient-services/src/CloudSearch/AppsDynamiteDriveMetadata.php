<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteDriveMetadata extends \Google\Model
{
  protected $aclFixRequestType = AppsDynamiteDriveMetadataAclFixRequest::class;
  protected $aclFixRequestDataType = '';
  protected $aclFixStatusType = AppsDynamiteDriveMetadataAclFixStatus::class;
  protected $aclFixStatusDataType = '';
  
  public $canEdit;
  
  public $canShare;
  
  public $canView;
  
  public $driveAction;
  
  public $driveState;
  protected $embedUrlType = TrustedResourceUrlProto::class;
  protected $embedUrlDataType = '';
  
  public $encryptedDocId;
  
  public $encryptedResourceKey;
  
  public $externalMimetype;
  
  public $id;
  
  public $isDownloadRestricted;
  
  public $isOwner;
  protected $legacyUploadMetadataType = AppsDynamiteDriveMetadataLegacyUploadMetadata::class;
  protected $legacyUploadMetadataDataType = '';
  
  public $mimetype;
  
  public $organizationDisplayName;
  protected $shortcutAuthorizedItemIdType = AuthorizedItemId::class;
  protected $shortcutAuthorizedItemIdDataType = '';
  
  public $shouldNotRender;
  
  public $thumbnailHeight;
  
  public $thumbnailUrl;
  
  public $thumbnailWidth;
  
  public $title;
  
  public $urlFragment;
  protected $wrappedResourceKeyType = WrappedResourceKey::class;
  protected $wrappedResourceKeyDataType = '';

  
  public function setAclFixRequest(AppsDynamiteDriveMetadataAclFixRequest $aclFixRequest)
  {
    $this->aclFixRequest = $aclFixRequest;
  }
  
  public function getAclFixRequest()
  {
    return $this->aclFixRequest;
  }
  
  public function setAclFixStatus(AppsDynamiteDriveMetadataAclFixStatus $aclFixStatus)
  {
    $this->aclFixStatus = $aclFixStatus;
  }
  
  public function getAclFixStatus()
  {
    return $this->aclFixStatus;
  }
  
  public function setCanEdit($canEdit)
  {
    $this->canEdit = $canEdit;
  }
  
  public function getCanEdit()
  {
    return $this->canEdit;
  }
  
  public function setCanShare($canShare)
  {
    $this->canShare = $canShare;
  }
  
  public function getCanShare()
  {
    return $this->canShare;
  }
  
  public function setCanView($canView)
  {
    $this->canView = $canView;
  }
  
  public function getCanView()
  {
    return $this->canView;
  }
  
  public function setDriveAction($driveAction)
  {
    $this->driveAction = $driveAction;
  }
  
  public function getDriveAction()
  {
    return $this->driveAction;
  }
  
  public function setDriveState($driveState)
  {
    $this->driveState = $driveState;
  }
  
  public function getDriveState()
  {
    return $this->driveState;
  }
  
  public function setEmbedUrl(TrustedResourceUrlProto $embedUrl)
  {
    $this->embedUrl = $embedUrl;
  }
  
  public function getEmbedUrl()
  {
    return $this->embedUrl;
  }
  
  public function setEncryptedDocId($encryptedDocId)
  {
    $this->encryptedDocId = $encryptedDocId;
  }
  
  public function getEncryptedDocId()
  {
    return $this->encryptedDocId;
  }
  
  public function setEncryptedResourceKey($encryptedResourceKey)
  {
    $this->encryptedResourceKey = $encryptedResourceKey;
  }
  
  public function getEncryptedResourceKey()
  {
    return $this->encryptedResourceKey;
  }
  
  public function setExternalMimetype($externalMimetype)
  {
    $this->externalMimetype = $externalMimetype;
  }
  
  public function getExternalMimetype()
  {
    return $this->externalMimetype;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIsDownloadRestricted($isDownloadRestricted)
  {
    $this->isDownloadRestricted = $isDownloadRestricted;
  }
  
  public function getIsDownloadRestricted()
  {
    return $this->isDownloadRestricted;
  }
  
  public function setIsOwner($isOwner)
  {
    $this->isOwner = $isOwner;
  }
  
  public function getIsOwner()
  {
    return $this->isOwner;
  }
  
  public function setLegacyUploadMetadata(AppsDynamiteDriveMetadataLegacyUploadMetadata $legacyUploadMetadata)
  {
    $this->legacyUploadMetadata = $legacyUploadMetadata;
  }
  
  public function getLegacyUploadMetadata()
  {
    return $this->legacyUploadMetadata;
  }
  
  public function setMimetype($mimetype)
  {
    $this->mimetype = $mimetype;
  }
  
  public function getMimetype()
  {
    return $this->mimetype;
  }
  
  public function setOrganizationDisplayName($organizationDisplayName)
  {
    $this->organizationDisplayName = $organizationDisplayName;
  }
  
  public function getOrganizationDisplayName()
  {
    return $this->organizationDisplayName;
  }
  
  public function setShortcutAuthorizedItemId(AuthorizedItemId $shortcutAuthorizedItemId)
  {
    $this->shortcutAuthorizedItemId = $shortcutAuthorizedItemId;
  }
  
  public function getShortcutAuthorizedItemId()
  {
    return $this->shortcutAuthorizedItemId;
  }
  
  public function setShouldNotRender($shouldNotRender)
  {
    $this->shouldNotRender = $shouldNotRender;
  }
  
  public function getShouldNotRender()
  {
    return $this->shouldNotRender;
  }
  
  public function setThumbnailHeight($thumbnailHeight)
  {
    $this->thumbnailHeight = $thumbnailHeight;
  }
  
  public function getThumbnailHeight()
  {
    return $this->thumbnailHeight;
  }
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
  
  public function setThumbnailWidth($thumbnailWidth)
  {
    $this->thumbnailWidth = $thumbnailWidth;
  }
  
  public function getThumbnailWidth()
  {
    return $this->thumbnailWidth;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUrlFragment($urlFragment)
  {
    $this->urlFragment = $urlFragment;
  }
  
  public function getUrlFragment()
  {
    return $this->urlFragment;
  }
  
  public function setWrappedResourceKey(WrappedResourceKey $wrappedResourceKey)
  {
    $this->wrappedResourceKey = $wrappedResourceKey;
  }
  
  public function getWrappedResourceKey()
  {
    return $this->wrappedResourceKey;
  }
}


class_alias(AppsDynamiteDriveMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteDriveMetadata');
