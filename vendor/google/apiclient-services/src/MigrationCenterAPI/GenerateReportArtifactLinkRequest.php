<?php


namespace Google\Service\MigrationCenterAPI;

class GenerateReportArtifactLinkRequest extends \Google\Model
{
  
  public const ARTIFACT_TYPE_ARTIFACT_TYPE_UNSPECIFIED = 'ARTIFACT_TYPE_UNSPECIFIED';
  
  public const ARTIFACT_TYPE_PRESENTATION = 'PRESENTATION';
  
  public const ARTIFACT_TYPE_SPREADSHEET = 'SPREADSHEET';
  
  public const ARTIFACT_TYPE_CSV = 'CSV';
  
  public $artifactType;

  
  public function setArtifactType($artifactType)
  {
    $this->artifactType = $artifactType;
  }
  
  public function getArtifactType()
  {
    return $this->artifactType;
  }
}


class_alias(GenerateReportArtifactLinkRequest::class, 'Google_Service_MigrationCenterAPI_GenerateReportArtifactLinkRequest');
