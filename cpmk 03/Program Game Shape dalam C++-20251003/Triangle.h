#ifndef TRIANGLE_H
#define TRIANGLE_H

#include "Shape.h"

class Triangle : public Shape {
public:
    explicit Triangle(const sf::Vector2f& position, float size);

    void update(const sf::RenderWindow& window) override;
    void draw(sf::RenderWindow& window) const override;
    sf::FloatRect getBoundingBox() const override;

private:
    sf::ConvexShape shape;
};

#endif // TRIANGLE_H
