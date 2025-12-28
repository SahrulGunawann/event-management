<?php


namespace Google\Service\Backupdr;

class ManagementServer extends \Google\Collection
{
  
  public const STATE_INSTANCE_STATE_UNSPECIFIED = 'INSTANCE_STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_ERROR = 'ERROR';
  
  public const TYPE_INSTANCE_TYPE_UNSPECIFIED = 'INSTANCE_TYPE_UNSPECIFIED';
  
  public const TYPE_BACKUP_RESTORE = 'BACKUP_RESTORE';
  protected $collection_key = 'networks';
  
  public $baProxyUri;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  protected $managementUriType = ManagementURI::class;
  protected $managementUriDataType = '';
  
  public $name;
  protected $networksType = NetworkConfig::class;
  protected $networksDataType = 'array';
  
  public $oauth2ClientId;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $type;
  
  public $updateTime;
  protected $workforceIdentityBasedManagementUriType = WorkforceIdentityBasedManagementURI::class;
  protected $workforceIdentityBasedManagementUriDataType = '';
  protected $workforceIdentityBasedOauth2ClientIdType = WorkforceIdentityBasedOAuth2ClientID::class;
  protected $workforceIdentityBasedOauth2ClientIdDataType = '';

  
  public function setBaProxyUri($baProxyUri)
  {
    $this->baProxyUri = $baProxyUri;
  }
  
  public function getBaProxyUri()
  {
    return $this->baProxyUri;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManagementUri(ManagementURI $managementUri)
  {
    $this->managementUri = $managementUri;
  }
  
  public function getManagementUri()
  {
    return $this->managementUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworks($networks)
  {
    $this->networks = $networks;
  }
  
  public function getNetworks()
  {
    return $this->networks;
  }
  
  public function setOauth2ClientId($oauth2ClientId)
  {
    $this->oauth2ClientId = $oauth2ClientId;
  }
  
  public function getOauth2ClientId()
  {
    return $this->oauth2ClientId;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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
  
  public function setWorkforceIdentityBasedManagementUri(WorkforceIdentityBasedManagementURI $workforceIdentityBasedManagementUri)
  {
    $this->workforceIdentityBasedManagementUri = $workforceIdentityBasedManagementUri;
  }
  
  public function getWorkforceIdentityBasedManagementUri()
  {
    return $this->workforceIdentityBasedManagementUri;
  }
  
  public function setWorkforceIdentityBasedOauth2ClientId(WorkforceIdentityBasedOAuth2ClientID $workforceIdentityBasedOauth2ClientId)
  {
    $this->workforceIdentityBasedOauth2ClientId = $workforceIdentityBasedOauth2ClientId;
  }
  
  public function getWorkforceIdentityBasedOauth2ClientId()
  {
    return $this->workforceIdentityBasedOauth2ClientId;
  }
}


class_alias(ManagementServer::class, 'Google_Service_Backupdr_ManagementServer');
