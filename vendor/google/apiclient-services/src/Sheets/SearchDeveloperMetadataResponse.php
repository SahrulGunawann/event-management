<?php


namespace Google\Service\Sheets;

class SearchDeveloperMetadataResponse extends \Google\Collection
{
  protected $collection_key = 'matchedDeveloperMetadata';
  protected $matchedDeveloperMetadataType = MatchedDeveloperMetadata::class;
  protected $matchedDeveloperMetadataDataType = 'array';

  
  public function setMatchedDeveloperMetadata($matchedDeveloperMetadata)
  {
    $this->matchedDeveloperMetadata = $matchedDeveloperMetadata;
  }
  
  public function getMatchedDeveloperMetadata()
  {
    return $this->matchedDeveloperMetadata;
  }
}


class_alias(SearchDeveloperMetadataResponse::class, 'Google_Service_Sheets_SearchDeveloperMetadataResponse');
