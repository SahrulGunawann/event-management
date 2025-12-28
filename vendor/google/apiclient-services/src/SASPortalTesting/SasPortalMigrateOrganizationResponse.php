<?php


namespace Google\Service\SASPortalTesting;

class SasPortalMigrateOrganizationResponse extends \Google\Collection
{
  protected $collection_key = 'deploymentAssociation';
  protected $deploymentAssociationType = SasPortalDeploymentAssociation::class;
  protected $deploymentAssociationDataType = 'array';

  
  public function setDeploymentAssociation($deploymentAssociation)
  {
    $this->deploymentAssociation = $deploymentAssociation;
  }
  
  public function getDeploymentAssociation()
  {
    return $this->deploymentAssociation;
  }
}


class_alias(SasPortalMigrateOrganizationResponse::class, 'Google_Service_SASPortalTesting_SasPortalMigrateOrganizationResponse');
