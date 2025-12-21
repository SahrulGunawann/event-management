<?php


namespace Google\Service\Docs\Resource;

use Google\Service\Docs\BatchUpdateDocumentRequest;
use Google\Service\Docs\BatchUpdateDocumentResponse;
use Google\Service\Docs\Document;


class Documents extends \Google\Service\Resource
{
  
  public function batchUpdate($documentId, BatchUpdateDocumentRequest $postBody, $optParams = [])
  {
    $params = ['documentId' => $documentId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateDocumentResponse::class);
  }
  
  public function create(Document $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Document::class);
  }
  
  public function get($documentId, $optParams = [])
  {
    $params = ['documentId' => $documentId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Document::class);
  }
}


class_alias(Documents::class, 'Google_Service_Docs_Resource_Documents');
