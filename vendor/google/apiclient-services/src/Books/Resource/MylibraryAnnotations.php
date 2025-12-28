<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Annotation;
use Google\Service\Books\Annotations;
use Google\Service\Books\AnnotationsSummary;
use Google\Service\Books\BooksEmpty;


class MylibraryAnnotations extends \Google\Service\Resource
{
  
  public function delete($annotationId, $optParams = [])
  {
    $params = ['annotationId' => $annotationId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], BooksEmpty::class);
  }
  
  public function insert(Annotation $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Annotation::class);
  }
  
  public function listMylibraryAnnotations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Annotations::class);
  }
  
  public function summary($layerIds, $volumeId, $optParams = [])
  {
    $params = ['layerIds' => $layerIds, 'volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('summary', [$params], AnnotationsSummary::class);
  }
  
  public function update($annotationId, Annotation $postBody, $optParams = [])
  {
    $params = ['annotationId' => $annotationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Annotation::class);
  }
}


class_alias(MylibraryAnnotations::class, 'Google_Service_Books_Resource_MylibraryAnnotations');
