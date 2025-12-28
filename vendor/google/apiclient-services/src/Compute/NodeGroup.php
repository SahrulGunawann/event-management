<?php


namespace Google\Service\Compute;

class NodeGroup extends \Google\Model
{
  
  public const MAINTENANCE_INTERVAL_AS_NEEDED = 'AS_NEEDED';
  
  public const MAINTENANCE_INTERVAL_RECURRENT = 'RECURRENT';
  
  public const MAINTENANCE_POLICY_DEFAULT = 'DEFAULT';
  public const MAINTENANCE_POLICY_MAINTENANCE_POLICY_UNSPECIFIED = 'MAINTENANCE_POLICY_UNSPECIFIED';
  
  public const MAINTENANCE_POLICY_MIGRATE_WITHIN_NODE_GROUP = 'MIGRATE_WITHIN_NODE_GROUP';
  
  public const MAINTENANCE_POLICY_RESTART_IN_PLACE = 'RESTART_IN_PLACE';
  public const STATUS_CREATING = 'CREATING';
  public const STATUS_DELETING = 'DELETING';
  public const STATUS_INVALID = 'INVALID';
  public const STATUS_READY = 'READY';
  protected $autoscalingPolicyType = NodeGroupAutoscalingPolicy::class;
  protected $autoscalingPolicyDataType = '';
  
  public $creationTimestamp;
  
  public $description;
  
  public $fingerprint;
  
  public $id;
  
  public $kind;
  
  public $locationHint;
  
  public $maintenanceInterval;
  
  public $maintenancePolicy;
  protected $maintenanceWindowType = NodeGroupMaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  
  public $name;
  
  public $nodeTemplate;
  
  public $selfLink;
  protected $shareSettingsType = ShareSettings::class;
  protected $shareSettingsDataType = '';
  
  public $size;
  
  public $status;
  
  public $zone;

  
  public function setAutoscalingPolicy(NodeGroupAutoscalingPolicy $autoscalingPolicy)
  {
    $this->autoscalingPolicy = $autoscalingPolicy;
  }
  
  public function getAutoscalingPolicy()
  {
    return $this->autoscalingPolicy;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocationHint($locationHint)
  {
    $this->locationHint = $locationHint;
  }
  
  public function getLocationHint()
  {
    return $this->locationHint;
  }
  
  public function setMaintenanceInterval($maintenanceInterval)
  {
    $this->maintenanceInterval = $maintenanceInterval;
  }
  
  public function getMaintenanceInterval()
  {
    return $this->maintenanceInterval;
  }
  
  public function setMaintenancePolicy($maintenancePolicy)
  {
    $this->maintenancePolicy = $maintenancePolicy;
  }
  
  public function getMaintenancePolicy()
  {
    return $this->maintenancePolicy;
  }
  
  public function setMaintenanceWindow(NodeGroupMaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeTemplate($nodeTemplate)
  {
    $this->nodeTemplate = $nodeTemplate;
  }
  
  public function getNodeTemplate()
  {
    return $this->nodeTemplate;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setShareSettings(ShareSettings $shareSettings)
  {
    $this->shareSettings = $shareSettings;
  }
  
  public function getShareSettings()
  {
    return $this->shareSettings;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(NodeGroup::class, 'Google_Service_Compute_NodeGroup');
