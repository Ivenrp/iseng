#include <SFML/Graphics.hpp>
#include <vector>
#include <memory>
#include <ctime>
#include <optional>

#include "Circle.h"
#include "Rectangle.h"
#include "Triangle.h"

int main() {
    srand(time(nullptr)); // Seed for random numbers

    const unsigned int WIDTH = 1200;
    const unsigned int HEIGHT = 800;

    // SFML 3.x uses braced initialization for VideoMode from a vector
    sf::RenderWindow window(sf::VideoMode({WIDTH, HEIGHT}), "Shape Collision Game");
    window.setFramerateLimit(60);

    std::vector<std::unique_ptr<Shape>> shapes;
    sf::Clock spawnClock; // Timer to control when new shapes are created

    while (window.isOpen()) {
        // --- Event Handling (SFML 3.x style) ---
        while (auto event = window.pollEvent()) {
            // The event is an optional, check if it has a value
            if (event->is<sf::Event::Closed>()) {
                window.close();
            }
        }

        // --- Game Logic ---

        // Spawn new shapes every 0.5 seconds
        if (spawnClock.getElapsedTime().asSeconds() > 0.5f && shapes.size() < 100) {
            int shapeType = rand() % 3;
            if (shapeType == 0) {
                // Spawn a circle
                float radius = 20 + rand() % 30;
                sf::Vector2f pos(rand() % (WIDTH - (int)radius*2) + radius, rand() % (HEIGHT - (int)radius*2) + radius);
                auto circle = std::make_unique<Circle>(pos, radius);
                circle->setVelocity(sf::Vector2f(-4 + rand() % 9, -4 + rand() % 9));
                shapes.push_back(std::move(circle));
            } else if (shapeType == 1) {
                // Spawn a rectangle
                sf::Vector2f size(40 + rand() % 60, 40 + rand() % 60);
                sf::Vector2f pos(rand() % (WIDTH - (int)size.x) + size.x/2, rand() % (HEIGHT - (int)size.y) + size.y/2);
                auto rect = std::make_unique<Rectangle>(pos, size);
                rect->setVelocity(sf::Vector2f(-4 + rand() % 9, -4 + rand() % 9));
                shapes.push_back(std::move(rect));
            } else {
                // Spawn a triangle
                float size = 40 + rand() % 50;
                sf::Vector2f pos(rand() % (WIDTH - (int)size) + size/2, rand() % (HEIGHT - (int)size) + size/2);
                auto tri = std::make_unique<Triangle>(pos, size);
                tri->setVelocity(sf::Vector2f(-4 + rand() % 9, -4 + rand() % 9));
                shapes.push_back(std::move(tri));
            }
            spawnClock.restart();
        }

        // Update all shapes
        for (auto& shape : shapes) {
            shape->update(window);
        }

        // Collision detection
        std::vector<bool> to_be_removed(shapes.size(), false);
        for (size_t i = 0; i < shapes.size(); ++i) {
            for (size_t j = i + 1; j < shapes.size(); ++j) {
                sf::FloatRect box1 = shapes[i]->getBoundingBox();
                sf::FloatRect box2 = shapes[j]->getBoundingBox();

                // Manual intersection test using SFML 3.x .position and .size members
                if (box1.position.x < box2.position.x + box2.size.x &&
                    box1.position.x + box1.size.x > box2.position.x &&
                    box1.position.y < box2.position.y + box2.size.y &&
                    box1.position.y + box1.size.y > box2.position.y) {
                    to_be_removed[i] = true;
                    to_be_removed[j] = true;
                }
            }
        }

        // Remove collided shapes by iterating backwards
        for (int i = shapes.size() - 1; i >= 0; --i) {
            if (to_be_removed[i]) {
                shapes.erase(shapes.begin() + i);
            }
        }

        // --- Rendering ---
        window.clear(sf::Color::Black);

        for (const auto& shape : shapes) {
            shape->draw(window);
        }

        window.display();
    }

    return 0;
}