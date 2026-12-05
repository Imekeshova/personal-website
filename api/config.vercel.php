<?php
/**
 * Configuration on Vercel. No secrets in this file: values come from the project's encrypted
 * environment variables (Vercel → Project → Settings → Environment Variables).
 */
return [
    'base_url'       => getenv('BASE_URL') ?: '',
    'storage'        => 'blob',                                   // private Vercel Blob store
    'blob_token'     => getenv('BLOB_READ_WRITE_TOKEN') ?: '',    // older stores: read-write token
    'blob_store_id'  => getenv('BLOB_STORE_ID') ?: '',            // newer stores: store ID + short-lived OIDC token
    'blob_oidc_token' => $_SERVER['HTTP_X_VERCEL_OIDC_TOKEN'] ?? (getenv('VERCEL_OIDC_TOKEN') ?: ''),
    'ip_salt'        => getenv('IP_SALT') ?: '',
    'session_store'  => 'cookie',                                 // no shared disk between serverless instances
    'session_secret' => getenv('SESSION_SECRET') ?: '',
];
