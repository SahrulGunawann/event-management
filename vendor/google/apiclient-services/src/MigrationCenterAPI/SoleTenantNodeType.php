<?php


namespace Google\Service\MigrationCenterAPI;

class SoleTenantNodeType extends \Google\Model
{
  
  public $nodeName;

  
  public function setNodeName($nodeName)
  {
    $this->nodeName = $nodeName;
  }
  
  public function getNodeName()
  {
    return $this->nodeName;
  }
}


class_alias(SoleTenantNodeType::class, 'Google_Service_MigrationCenterAPI_SoleTenantNodeType');
