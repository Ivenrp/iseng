#ifndef SHAPE_H
#define SHAPE_H

#include <SFML/Graphics.hpp>
#include <memory>

// Abstract Base Class for all game shapes.
class Shape {
public:
    // Virtual destructor is crucial for a polymorphic base class.
    virtual ~Shape() = default;

    // Moves the shape based on its velocity and handles bouncing off window edges.
    virtual void update(const sf::RenderWindow& window) = 0;

    // Draws the shape to the window.
    virtual void draw(sf::RenderWindow& window) const = 0;

    // Returns the global bounding box of the shape for collision detection.
    virtual sf::FloatRect getBoundingBox() const = 0;

    // Sets the velocity of the shape.
    void setVelocity(const sf::Vector2f& vel) {
        velocity = vel;
    }

    sf::Vector2f getVelocity() const {
        return velocity;
    }

protected:
    sf::Vector2f velocity;
};

#endif // SHAPE_H
