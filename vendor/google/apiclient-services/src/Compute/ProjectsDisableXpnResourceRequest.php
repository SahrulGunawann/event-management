<?php


namespace Google\Service\Compute;

class ProjectsDisableXpnResourceRequest extends \Google\Model
{
  protected $xpnResourceType = XpnResourceId::class;
  protected $xpnResourceDataType = '';

  
  public function setXpnResource(XpnResourceId $xpnResource)
  {
    $this->xpnResource = $xpnResource;
  }
  
  public function getXpnResource()
  {
    return $this->xpnResource;
  }
}


class_alias(ProjectsDisableXpnResourceRequest::class, 'Google_Service_Compute_ProjectsDisableXpnResourceRequest');
