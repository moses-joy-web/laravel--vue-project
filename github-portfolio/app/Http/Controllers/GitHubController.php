<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GitHubController extends Controller
{
    public function getUserData($username)
    {
        try {
            // Get user data from GitHub
            $userResponse = Http::get("https://api.github.com/users/{$username}");
            
            // Check if user exists
            if ($userResponse->status() === 404) {
                return response()->json(['error' => 'User not found'], 404);
            }
            
            $userData = $userResponse->json();
            
            // Get user's repositories
            $reposResponse = Http::get("https://api.github.com/users/{$username}/repos?sort=updated&per_page=10");
            $reposData = $reposResponse->json();
            
            return response()->json([
                'user' => $userData,
                'repos' => $reposData
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }
}