<?php


namespace Google\Service\Compute;

class ProjectsEnableXpnResourceRequest extends \Google\Model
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


class_alias(ProjectsEnableXpnResourceRequest::class, 'Google_Service_Compute_ProjectsEnableXpnResourceRequest');
