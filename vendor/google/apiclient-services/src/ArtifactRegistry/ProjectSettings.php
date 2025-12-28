<?php


namespace Google\Service\ArtifactRegistry;

class ProjectSettings extends \Google\Model
{
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_STATE_UNSPECIFIED = 'REDIRECTION_STATE_UNSPECIFIED';
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_FROM_GCR_IO_DISABLED = 'REDIRECTION_FROM_GCR_IO_DISABLED';
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_FROM_GCR_IO_ENABLED = 'REDIRECTION_FROM_GCR_IO_ENABLED';
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_FROM_GCR_IO_FINALIZED = 'REDIRECTION_FROM_GCR_IO_FINALIZED';
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_FROM_GCR_IO_ENABLED_AND_COPYING = 'REDIRECTION_FROM_GCR_IO_ENABLED_AND_COPYING';
  
  public const LEGACY_REDIRECTION_STATE_REDIRECTION_FROM_GCR_IO_PARTIAL_AND_COPYING = 'REDIRECTION_FROM_GCR_IO_PARTIAL_AND_COPYING';
  
  public $legacyRedirectionState;
  
  public $name;
  
  public $pullPercent;

  
  public function setLegacyRedirectionState($legacyRedirectionState)
  {
    $this->legacyRedirectionState = $legacyRedirectionState;
  }
  
  public function getLegacyRedirectionState()
  {
    return $this->legacyRedirectionState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPullPercent($pullPercent)
  {
    $this->pullPercent = $pullPercent;
  }
  
  public function getPullPercent()
  {
    return $this->pullPercent;
  }
}


class_alias(ProjectSettings::class, 'Google_Service_ArtifactRegistry_ProjectSettings');
