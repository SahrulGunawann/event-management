<?php


namespace Google\Service\DatabaseMigrationService;

class DescribeConversionWorkspaceRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'revisions';
  protected $revisionsType = ConversionWorkspace::class;
  protected $revisionsDataType = 'array';

  
  public function setRevisions($revisions)
  {
    $this->revisions = $revisions;
  }
  
  public function getRevisions()
  {
    return $this->revisions;
  }
}


class_alias(DescribeConversionWorkspaceRevisionsResponse::class, 'Google_Service_DatabaseMigrationService_DescribeConversionWorkspaceRevisionsResponse');
