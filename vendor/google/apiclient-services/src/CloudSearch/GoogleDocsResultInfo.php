<?php


namespace Google\Service\CloudSearch;

class GoogleDocsResultInfo extends \Google\Model
{
  
  public $attachmentSha1;
  protected $cosmoIdType = Id::class;
  protected $cosmoIdDataType = '';
  
  public $cosmoNameSpace;
  
  public $encryptedId;
  
  public $mimeType;
  protected $shareScopeType = ShareScope::class;
  protected $shareScopeDataType = '';

  
  public function setAttachmentSha1($attachmentSha1)
  {
    $this->attachmentSha1 = $attachmentSha1;
  }
  
  public function getAttachmentSha1()
  {
    return $this->attachmentSha1;
  }
  
  public function setCosmoId(Id $cosmoId)
  {
    $this->cosmoId = $cosmoId;
  }
  
  public function getCosmoId()
  {
    return $this->cosmoId;
  }
  
  public function setCosmoNameSpace($cosmoNameSpace)
  {
    $this->cosmoNameSpace = $cosmoNameSpace;
  }
  
  public function getCosmoNameSpace()
  {
    return $this->cosmoNameSpace;
  }
  
  public function setEncryptedId($encryptedId)
  {
    $this->encryptedId = $encryptedId;
  }
  
  public function getEncryptedId()
  {
    return $this->encryptedId;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setShareScope(ShareScope $shareScope)
  {
    $this->shareScope = $shareScope;
  }
  
  public function getShareScope()
  {
    return $this->shareScope;
  }
}


class_alias(GoogleDocsResultInfo::class, 'Google_Service_CloudSearch_GoogleDocsResultInfo');
